<?php
// Display messages
if(isset($_SESSION['message'])) {
    echo '<script>window.addEventListener("DOMContentLoaded",function(){showCartToast("'.addslashes($_SESSION['message']).'");});</script>';
    unset($_SESSION['message']);
}
if(isset($_GET['error'])) {
    echo '<script>window.addEventListener("DOMContentLoaded",function(){showCartToast("'.addslashes(htmlspecialchars($_GET['error'])).'","danger");});</script>';
}
?>

<!-- Toast container -->
<style>
#cartToast .toast-body {
  font-size: 1.25rem;
  padding: 1.25rem 2rem;
}
#cartToast {
  min-width: 320px;
  border-radius: 1.25rem !important;
  box-shadow: 0 6px 32px rgba(44,62,80,0.13);
}
</style>
<div aria-live="polite" aria-atomic="true" class="position-fixed bottom-0 end-0 p-3" style="z-index: 1080">
  <div id="cartToast" class="toast align-items-center text-bg-success border-0" role="alert" aria-live="assertive" aria-atomic="true">
    <div class="d-flex">
      <div class="toast-body" id="cartToastBody">
        <!-- Message will be inserted here -->
      </div>
      <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
    </div>
  </div>
</div>

<script>
function showCartToast(message, type = 'success') {
    var toastEl = document.getElementById('cartToast');
    var toastBody = document.getElementById('cartToastBody');
    toastBody.textContent = message;
    toastEl.className = 'toast align-items-center text-bg-' + (type === 'danger' ? 'danger' : 'success') + ' border-0';
    var toast = new bootstrap.Toast(toastEl, { delay: 3000 });
    toast.show();
}
</script> 