document.addEventListener('DOMContentLoaded', function () {
  var form = document.getElementById('statusForm');
  var resultEl = document.getElementById('result');
  if (!form || !resultEl) return;

  function isFileProtocol() {
    return window.location.protocol === 'file:';
  }

  form.addEventListener('submit', function (e) {
    e.preventDefault();

    if (isFileProtocol()) {
      resultEl.innerHTML =
        '<span style="color:#a33">Open this page through <strong>http://localhost/&lt;your-folder&gt;/check_status.html</strong> (XAMPP), not by double-clicking the file.</span>';
      return;
    }

    resultEl.innerHTML = 'Loading…';
    var formData = new FormData(form);

    fetch('backend/status.php', {
      method: 'POST',
      body: formData,
    })
      .then(function (res) {
        if (!res.ok) throw new Error('HTTP ' + res.status);
        return res.text();
      })
      .then(function (data) {
        resultEl.innerHTML = data;
      })
      .catch(function (err) {
        resultEl.innerHTML =
          '<span style="color:#a33">Could not reach the server. Use <strong>http://localhost/...</strong> and make sure Apache + MySQL are running. (' +
          (err && err.message ? err.message : 'network error') +
          ')</span>';
      });
  });
});
