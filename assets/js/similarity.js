function checkSimilarity(title, abstract, csrfToken, excludeId) {
    return $.ajax({
        url: BASE_URL + 'ajax/check-similarity.php',
        method: 'POST',
        data: {
            title: title,
            abstract: abstract,
            csrf_token: csrfToken,
            exclude_id: excludeId || ''
        },
        dataType: 'json'
    });
}

function renderSimilarityResults(results, container) {
    var html = '';
    if (results && results.length > 0) {
        html = '<div class="table-responsive"><table class="table table-sm">';
        html += '<thead><tr><th>Similar Project</th><th>Title Score</th><th>Abstract Score</th><th>Overall</th></tr></thead><tbody>';

        results.forEach(function(r) {
            var cls = r.overall_score >= 70 ? 'similarity-high' :
                      (r.overall_score >= 40 ? 'similarity-medium' : 'similarity-low');
            html += '<tr>';
            html += '<td>' + $('<span>').text(r.title).html() + '</td>';
            html += '<td>' + r.title_score + '%</td>';
            html += '<td>' + r.abstract_score + '%</td>';
            html += '<td><div class="similarity-bar"><div class="progress-bar ' + cls + '" style="width:' + r.overall_score + '%">' + r.overall_score + '%</div></div></td>';
            html += '</tr>';
        });

        html += '</tbody></table></div>';
    } else {
        html = '<div class="alert alert-success mb-0"><i class="bi bi-check-circle me-1"></i>No significant similarities found.</div>';
    }

    $(container).html(html);
}
