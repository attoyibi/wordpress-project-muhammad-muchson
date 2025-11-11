function pad(num) {
  return num < 10 ? '0' + num : num;
}

function initCountdown(durationInSeconds, elementId) {
  let remaining = durationInSeconds;
  const el = document.getElementById(elementId);

  function update() {
    if (remaining <= 0) {
      clearInterval(timer);
      el.innerHTML = "<strong>Waktu Habis!</strong>";
      return;
    }

    const days = Math.floor(remaining / (60 * 60 * 24));
    const hours = Math.floor((remaining % (60 * 60 * 24)) / (60 * 60));
    const minutes = Math.floor((remaining % (60 * 60)) / 60);
    const seconds = remaining % 60;

    el.innerHTML = `${pad(days)} Hari : ${pad(hours)} Jam : ${pad(minutes)} Menit : ${pad(seconds)} Detik`;

    remaining--;
  }

  update();
  const timer = setInterval(update, 1000);
}
