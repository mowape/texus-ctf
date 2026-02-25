<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Mowape Nexus // Operative Directory</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;700&display=swap" rel="stylesheet">
</head>
<body>
    <div class="corporate-container">
        <header>
            <div class="logo">M</div>
            <h1>MOWAPE NEXUS</h1>
            <p class="subtitle">GLOBAL OPERATIVE DIRECTORY</p>
        </header>

        <main>
            <div class="search-panel">
                <p>Querying Nexus Database for Top-Tier Operative...</p>
                <button id="searchBtn" class="gold-btn">EXECUTE QUERY</button>
            </div>

            <div id="results" class="results-panel" style="display: none;">
                <h3>NEXUS RESPONSE:</h3>
                <pre id="jsonOutput"></pre>
            </div>
        </main>
    </div>

    <script>
        document.getElementById('searchBtn').addEventListener('click', function() {
            const resultsPanel = document.getElementById('results');
            const jsonOutput = document.getElementById('jsonOutput');
            
            const safeQuery = `
                query {
                    operative(id: 1) {
                        username
                        department
                    }
                }
            `;

            fetch('graphql.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ query: safeQuery })
            })
            .then(response => response.json())
            .then(data => {
                resultsPanel.style.display = 'block';
                jsonOutput.textContent = JSON.stringify(data, null, 4);
            })
            .catch(error => console.error('Error:', error));
        });
    </script>
</body>
</html>