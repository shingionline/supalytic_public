(function () {
    async function collectVisitorData(siteId) {
      try {
        const ipRes = await fetch('https://api.ipify.org?format=json');
        const ipData = await ipRes.json();
  
        const visitorInfo = {
          site_id: siteId,
          url: window.location.href,
          agent: navigator.userAgent,
          title: document.title,
          referrer: document.referrer ?? null,
          ip: ipData.ip,
        };

  
        await fetch('https://supalytic.com/api/new-visitor', {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json',
          },
          body: JSON.stringify(visitorInfo),
          credentials: 'omit'
        });
      } catch (error) {
        console.error('Supalytic visitor tracking failed:', error);
      }
    }
  
    function initTracking() {
      // Find the current script tag and get site_id from its data attribute
      const scriptTag = document.currentScript || [...document.getElementsByTagName('script')].pop();
      const siteId = scriptTag.getAttribute('data-site-id');
  
      if (!siteId) {
        console.warn('Supalytic: Missing data-site-id attribute');
        return;
      }
  
      collectVisitorData(siteId);
    }
  
    if (document.readyState === 'complete' || document.readyState === 'interactive') {
      initTracking();
    } else {
      window.addEventListener('DOMContentLoaded', initTracking);
    }
  })();
  