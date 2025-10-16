document.addEventListener('DOMContentLoaded', function(){
  const container = document.getElementById('upcoming-lectures');
  if (!container) return;

  async function load() {
    try {
      const res = await fetch('/Kabale Class/api/upcoming_lectures.php');
      if (!res.ok) throw new Error('Network response was not ok');
      const data = await res.json();
      render(data);
    } catch (e) {
      container.innerHTML = '<div class="dynamic-card">Failed to load upcoming lectures.</div>';
      console.error(e);
    }
  }

  function render(list) {
    if (!list || !list.length) {
      container.innerHTML = '<div class="dynamic-card" style="text-align: center; color: var(--text-secondary);"><h3 style="margin-bottom: 0.5rem;">📅 No Upcoming Lectures</h3><p>Check back later for your next scheduled lectures.</p></div>';
      return;
    }
    container.innerHTML = '';
    const ul = document.createElement('div');
    ul.className = 'live-list';
    list.forEach((item, index) => {
      const li = document.createElement('div');
      li.className = 'dynamic-card live-item';
      
      // Get status color and icon
      const statusConfig = getStatusConfig(item.status);
      
      li.innerHTML = `
        <div style="display: flex; align-items: center; gap: 0.75rem; margin-bottom: 1rem;">
          <div style="font-size: 1.5rem;">${statusConfig.icon}</div>
          <div>
            <h4 style="margin: 0; font-size: 1.125rem; font-weight: 700; color: var(--text-primary);">${escapeHtml(item.course_code)}</h4>
            <p style="margin: 0; color: var(--text-secondary); font-size: 0.875rem;">${escapeHtml(item.course_name)}</p>
          </div>
        </div>
        <div style="margin-bottom: 0.75rem;">
          <div style="display: flex; align-items: center; gap: 0.5rem; margin-bottom: 0.25rem;">
            <span style="font-size: 0.875rem;">🕒</span>
            <span style="font-weight: 600; color: var(--text-primary);">${escapeHtml(item.date_time)}</span>
          </div>
          <div style="display: flex; align-items: center; gap: 0.5rem;">
            <span style="font-size: 0.875rem;">📍</span>
            <span style="color: var(--text-secondary);">${escapeHtml(item.room)}</span>
          </div>
        </div>
        <div style="display: inline-flex; align-items: center; gap: 0.5rem; padding: 0.25rem 0.75rem; background: ${statusConfig.bgColor}; color: ${statusConfig.textColor}; border-radius: var(--radius-lg); font-size: 0.75rem; font-weight: 600; text-transform: uppercase; letter-spacing: 0.05em;">
          <span>${statusConfig.icon}</span>
          <span>${escapeHtml(item.status)}</span>
        </div>
      `;
      ul.appendChild(li);
      
      // Staggered animation
      li.style.opacity = 0;
      li.style.transform = 'translateY(20px)';
      setTimeout(() => {
        li.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
        li.style.opacity = 1;
        li.style.transform = 'translateY(0)';
      }, index * 100);
    });
    container.appendChild(ul);
  }

  function getStatusConfig(status) {
    const statusLower = status.toLowerCase();
    if (statusLower.includes('upcoming') || statusLower.includes('scheduled')) {
      return {
        icon: '⏰',
        bgColor: '#dbeafe',
        textColor: '#1e40af'
      };
    } else if (statusLower.includes('ongoing') || statusLower.includes('active')) {
      return {
        icon: '🔴',
        bgColor: '#fef2f2',
        textColor: '#dc2626'
      };
    } else if (statusLower.includes('completed') || statusLower.includes('finished')) {
      return {
        icon: '✅',
        bgColor: '#f0fdf4',
        textColor: '#16a34a'
      };
    } else {
      return {
        icon: '📋',
        bgColor: '#f1f5f9',
        textColor: '#475569'
      };
    }
  }

  function escapeHtml(s){ return (s+'').replace(/[&<>"']/g, function(c){ return {'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":"&#39;"}[c]; }); }

  load();
  setInterval(load, 30000); // refresh every 30s
});
