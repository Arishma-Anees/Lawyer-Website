// ============================================================
// LegalPK - Main JavaScript
// ============================================================

// Navbar scroll effect
window.addEventListener('scroll', () => {
    const nav = document.getElementById('mainNav');
    if (nav) {
        nav.classList.toggle('scrolled', window.scrollY > 50);
    }
});

// Mobile hamburger toggle
document.addEventListener('DOMContentLoaded', () => {
    const toggle = document.getElementById('navToggle');
    const links  = document.getElementById('navLinks');
    if (toggle && links) {
        toggle.addEventListener('click', () => {
            links.classList.toggle('open');
            toggle.classList.toggle('active');
        });
    }

    // Close mobile menu on link click
    document.querySelectorAll('.nav-link').forEach(link => {
        link.addEventListener('click', () => {
            if (links) links.classList.remove('open');
            if (toggle) toggle.classList.remove('active');
        });
    });

    // Animate elements on scroll
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.style.opacity = '1';
                entry.target.style.transform = 'translateY(0)';
            }
        });
    }, { threshold: 0.1 });

    document.querySelectorAll('.lawyer-card, .article-card, .crime-card, .stat-card, .hero-card').forEach(el => {
        el.style.opacity = '0';
        el.style.transform = 'translateY(20px)';
        el.style.transition = 'all 0.6s cubic-bezier(0.4, 0, 0.2, 1)';
        observer.observe(el);
    });

    // Progress bar animation
    document.querySelectorAll('.progress-fill').forEach(bar => {
        const width = bar.style.width;
        bar.style.width = '0';
        setTimeout(() => { bar.style.width = width; }, 300);
    });
});

// Confirm delete actions
document.querySelectorAll('a[href*="delete"]').forEach(link => {
    link.addEventListener('click', (e) => {
        if (!link.onclick && !confirm('Are you sure you want to delete this item?')) {
            e.preventDefault();
        }
    });
});

// Bookmark Toggle Logic
async function toggleBookmark(btn, type, id) {
    if (!btn || !type || !id) return;
    try {
        const fd = new FormData();
        fd.append('type', type);
        fd.append('item_id', id);

        const res = await fetch('toggle_bookmark.php', { method: 'POST', body: fd });
        const data = await res.json();

        if (data.success) {
            const icon = btn.querySelector('i');
            if (data.action === 'added') {
                btn.classList.add('active');
                btn.style.color = 'var(--green-dark)';
                icon.className = 'fas fa-bookmark';
            } else {
                btn.classList.remove('active');
                btn.style.color = 'var(--text-muted)';
                icon.className = 'far fa-bookmark';
            }
        } else {
            alert(data.message || 'An error occurred.');
            if(data.message.includes('login')) window.location.href = 'client/login.php';
        }
    } catch(err) {
        console.error(err);
    }
}
