/* 
  Power Tech Electrical Services Company Limited
  Main Script - Mobile Menu, Forms, and UI Interactions
*/

document.addEventListener('DOMContentLoaded', () => {
  // Mobile Menu Toggle
  const mobileMenuBtn = document.querySelector('.mobile-menu-btn');
  const navLinks = document.querySelector('.nav-links');
  
  if (mobileMenuBtn && navLinks) {
    mobileMenuBtn.addEventListener('click', () => {
      navLinks.classList.toggle('active');
      // Style toggle for the nav links
      if (navLinks.classList.contains('active')) {
        navLinks.style.display = 'flex';
        navLinks.style.flexDirection = 'column';
        navLinks.style.position = 'absolute';
        navLinks.style.top = '100%';
        navLinks.style.left = '0';
        navLinks.style.width = '100%';
        navLinks.style.backgroundColor = '#FFFFFF';
        navLinks.style.padding = '2rem';
        navLinks.style.boxShadow = '0 10px 15px rgba(0,0,0,0.1)';
        navLinks.style.zIndex = '999';
        navLinks.style.gap = '1.5rem';
      } else {
        navLinks.style.display = 'none';
      }
    });
  }

  // Smooth Scroll for anchor links
  document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function (e) {
      e.preventDefault();
      const target = document.querySelector(this.getAttribute('href'));
      if (target) {
        target.scrollIntoView({
          behavior: 'smooth'
        });
      }
    });
  });

  // Simple FAQ Accordion Logic
  const faqItems = document.querySelectorAll('.faq-item');
  faqItems.forEach(item => {
    const question = item.querySelector('.faq-question');
    if (question) {
      question.addEventListener('click', () => {
        item.classList.toggle('active');
        const answer = item.querySelector('.faq-answer');
        if (answer) {
          answer.style.display = item.classList.contains('active') ? 'block' : 'none';
        }
      });
    }
  });

  // Form Submission Logic (Placeholder for real backend integration)
  const forms = document.querySelectorAll('form');
  forms.forEach(form => {
    form.addEventListener('submit', (e) => {
      // Basic validation is handled by HTML5, but we can add more here
      // For now, let's just simulate a success message
      const submitBtn = form.querySelector('button[type="submit"]');
      if (submitBtn) {
        submitBtn.disabled = true;
        submitBtn.textContent = 'Submitting...';
      }
      
      // In a real scenario, you'd use fetch() to send the data to your API
      // e.g., fetch('api/contact.php', { method: 'POST', body: new FormData(form) })
      
      // Let's just show a simple alert for this demonstration
      setTimeout(() => {
        alert('Thank you! Your request has been sent successfully. We will contact you shortly.');
        form.reset();
        if (submitBtn) {
          submitBtn.disabled = false;
          submitBtn.textContent = 'Submit Request';
        }
      }, 1000);
    });
  });
});
