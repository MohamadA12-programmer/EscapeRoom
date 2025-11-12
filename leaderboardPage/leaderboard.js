
$(document).ready(function() {
    $.ajax({
        url: '../BackEnd/fetch_leaderboard.php',
        type: 'GET',
        dataType: 'json',
        success: function(data) {
            let tbody = $('#leaderboard-body');
            tbody.empty(); // Clear existing

            data.forEach(player => {
                tbody.append(`
                    <tr>
                        <td>${player.rank}</td>
                        <td>${player.username}</td>
                        <td>${player.time}</td>
                    </tr>
                `);
            });
        },
        error: function(err) {
            console.error("Failed to load leaderboard", err);
        }
    });
});
