(function () {
  var wordmark = document.querySelector('.footer-wordmark');
  if (!wordmark) return;

  var text = wordmark.textContent.trim();
  wordmark.textContent = '';

  // Conta solo le lettere (non spazi) per distribuire lo stagger
  var letterCount = text.replace(/\s/g, '').length;
  var letterIndex = 0;

  text.split('').forEach(function (char) {
    var span = document.createElement('span');
    span.className = 'wm-letter';

    if (char === ' ') {
      span.innerHTML = '<span class="wm-top">\u00A0</span><span class="wm-bot">\u00A0</span>';
    } else {
      var delay = (letterIndex / letterCount) * 0.18;
      span.style.transitionDelay = delay + 's';

      // Stagger inverso per wm-bot (arriva leggermente dopo wm-top)
      var topSpan = document.createElement('span');
      topSpan.className = 'wm-top';
      topSpan.textContent = char;
      topSpan.style.transitionDelay = delay + 's';

      var botSpan = document.createElement('span');
      botSpan.className = 'wm-bot';
      botSpan.textContent = char;
      botSpan.style.transitionDelay = delay + 's';

      span.appendChild(topSpan);
      span.appendChild(botSpan);
      letterIndex++;
    }

    wordmark.appendChild(span);
  });
})();
