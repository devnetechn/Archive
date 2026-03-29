<?php
require_once __DIR__ . '/../config/database.php';

class SimilarityChecker {
    private PDO $db;
    private array $stopWords = [
        'a','an','the','and','or','but','in','on','at','to','for','of','with',
        'by','from','is','are','was','were','be','been','being','have','has',
        'had','do','does','did','will','would','could','should','may','might',
        'shall','can','this','that','these','those','it','its','not','no',
        'as','if','then','than','so','such','very','just','about','above',
        'after','before','between','into','through','during','which','what',
        'where','when','who','whom','how','all','each','every','both','few',
        'more','most','other','some','any','only','own','same','also','using',
        'used','based','system','study','research','project','proposed','development'
    ];

    public function __construct() {
        $this->db = Database::getInstance();
    }

    public function checkSimilarity(string $title, string $abstract, ?int $excludeProjectId = null): array {
        // Get all approved projects to compare against
        $sql = "SELECT id, title, abstract, keywords FROM projects WHERE status = 'approved'";
        $params = [];

        if ($excludeProjectId) {
            $sql .= " AND id != ?";
            $params[] = $excludeProjectId;
        }

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        $projects = $stmt->fetchAll();

        $results = [];
        $normalizedTitle = $this->normalize($title);
        $normalizedAbstract = $this->normalize($abstract);

        foreach ($projects as $project) {
            $projTitle = $this->normalize($project['title']);
            $projAbstract = $this->normalize($project['abstract']);

            // Title similarity (40% weight)
            $titleScore = $this->hybridSimilarity($normalizedTitle, $projTitle);

            // Abstract similarity (60% weight)
            $abstractScore = $this->hybridSimilarity($normalizedAbstract, $projAbstract);

            // Weighted overall score
            $overallScore = ($titleScore * 0.4) + ($abstractScore * 0.6);

            if ($overallScore > 15) { // Only include if > 15% similarity
                $results[] = [
                    'project_id' => $project['id'],
                    'title' => $project['title'],
                    'title_score' => round($titleScore, 2),
                    'abstract_score' => round($abstractScore, 2),
                    'overall_score' => round($overallScore, 2)
                ];
            }
        }

        // Sort by overall score descending
        usort($results, fn($a, $b) => $b['overall_score'] <=> $a['overall_score']);

        return array_slice($results, 0, 10); // Return top 10
    }

    public function storeResults(int $projectId, array $results): void {
        // Delete old results
        $stmt = $this->db->prepare("DELETE FROM similarity_results WHERE project_id = ?");
        $stmt->execute([$projectId]);

        // Insert new results
        $stmt = $this->db->prepare("
            INSERT INTO similarity_results (project_id, compared_project_id, title_score, abstract_score, overall_score)
            VALUES (?, ?, ?, ?, ?)
        ");

        foreach ($results as $r) {
            $stmt->execute([
                $projectId,
                $r['project_id'],
                $r['title_score'],
                $r['abstract_score'],
                $r['overall_score']
            ]);
        }
    }

    public function getStoredResults(int $projectId): array {
        $stmt = $this->db->prepare("
            SELECT sr.*, p.title AS compared_title
            FROM similarity_results sr
            JOIN projects p ON sr.compared_project_id = p.id
            WHERE sr.project_id = ?
            ORDER BY sr.overall_score DESC
        ");
        $stmt->execute([$projectId]);
        return $stmt->fetchAll();
    }

    private function normalize(string $text): string {
        $text = strtolower($text);
        $text = preg_replace('/[^a-z0-9\s]/', '', $text);
        $text = preg_replace('/\s+/', ' ', trim($text));

        // Remove stop words
        $words = explode(' ', $text);
        $words = array_diff($words, $this->stopWords);

        return implode(' ', $words);
    }

    private function hybridSimilarity(string $text1, string $text2): float {
        if (empty($text1) || empty($text2)) return 0;

        // Method 1: similar_text percentage
        similar_text($text1, $text2, $similarTextScore);

        // Method 2: Jaccard word overlap
        $words1 = array_unique(explode(' ', $text1));
        $words2 = array_unique(explode(' ', $text2));

        $intersection = count(array_intersect($words1, $words2));
        $union = count(array_unique(array_merge($words1, $words2)));

        $jaccardScore = $union > 0 ? ($intersection / $union) * 100 : 0;

        // Average of both methods
        return ($similarTextScore + $jaccardScore) / 2;
    }
}
