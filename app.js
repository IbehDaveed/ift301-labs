const form = document.getElementById('contactForm');
const message = document.getElementById('message');
const feedback = document.getElementById('feedback');

form.addEventListener('submit', function (e) {
  e.preventDefault();

  if (message.value.trim().length < 10) {
    feedback.textContent = 'Error: Message must be at least 10 characters.';
    feedback.style.color = 'red';
  } else {
    feedback.textContent = 'Success! Your message has been sent.';
    feedback.style.color = 'green';
    form.reset();
  }
});