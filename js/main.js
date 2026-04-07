document.addEventListener('DOMContentLoaded', () => {
    const scanBtn = document.getElementById('scanBtn');
    const urlInput = document.getElementById('urlInput');
    const progress = document.querySelector('.progress-container');
    const resultDiv = document.getElementById('resultsArea');

    scanBtn.addEventListener('click', async () => {
        const urlValue = urlInput.value.trim();

        // 1. Validation
        if (urlValue === "" || !urlValue.includes('.')) {
            alert("Error: Please enter a valid website URL.");
            return;
        }

        // UI Reset
        resultDiv.style.display = 'none';
        progress.style.display = 'block';

        // 2. Ajax Backend Call
        try {
            const formData = new FormData();
            formData.append('url', urlValue);

            const response = await fetch('scanner.php', {
                method: 'POST',
                body: formData
            });

            const data = await response.json();

            // Simulate deep scan for UX
            setTimeout(() => {
                progress.style.display = 'none';
                displayResults(data);
            }, 1200);

        } catch (err) {
            progress.style.display = 'none';
            alert("Backend communication failed.");
        }
    });

    function displayResults(data) {
        resultDiv.className = `res-${data.category}`;
        resultDiv.style.display = 'block';
        
        let alertIcon = data.category === 'Safe' ? '✅' : '⚠️';
        
        resultDiv.innerHTML = `
            <h2>${alertIcon} Verdict: ${data.category}</h2>
            <p><strong>Threat Score:</strong> ${data.score}/100</p>
            <hr style="border:0; border-top:1px solid rgba(255,255,255,0.1);">
            <p><strong>Heuristics:</strong> ${data.reasons.join(' | ')}</p>
            <p><small>Analyzed via: ${data.engine}</small></p>
        `;
        
        // Red alert flash for dangerous sites
        if(data.score > 70) {
            document.body.style.boxShadow = "inset 0 0 50px rgba(255, 62, 62, 0.4)";
            setTimeout(() => document.body.style.boxShadow = "none", 1500);
        }
    }
});