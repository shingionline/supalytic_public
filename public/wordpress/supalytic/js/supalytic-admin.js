document.addEventListener('DOMContentLoaded', function () {
    const checkBtn = document.getElementById('checkTracking');
    const resultDiv = document.getElementById('trackingResult');
    const spinner = document.getElementById('spinner');

    if (checkBtn) {
        checkBtn.addEventListener('click', function () {
            resultDiv.innerHTML = '';
            spinner.style.display = 'inline-block';

            fetch('https://supalytic.com/api/check-tracking', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ site_id: supalyticVars.siteId })
            })
            .then(async response => {
                const data = await response.json();
                spinner.style.display = 'none';
                resultDiv.textContent = data.message || 'No message returned';
                resultDiv.style.color = response.ok ? 'green' : 'red';
            })
            .catch(error => {
                spinner.style.display = 'none';
                resultDiv.textContent = 'Error checking tracking code.';
                resultDiv.style.color = 'red';
            });
        });
    }
});
