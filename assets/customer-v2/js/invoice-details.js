/* Invoice (v2): print / "Download PDF". ?print=1 (the list's Download button) opens the print dialog. */
(function () {
  'use strict';
  var btn = document.getElementById('printBtn');
  if (btn) btn.addEventListener('click', function () { window.print(); });
  if (new URLSearchParams(location.search).get('print') === '1') {
    window.addEventListener('load', function () { setTimeout(function () { window.print(); }, 300); });
  }
})();
