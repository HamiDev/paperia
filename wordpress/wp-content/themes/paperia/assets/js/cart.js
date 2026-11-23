/**
 * Debounced quantity updates on the cart page.
 */
(function () {
  var timer = 0;

  function submitCart(form, attempt) {
    if (!(form instanceof HTMLFormElement) || !form.isConnected) {
      return;
    }

    if (form.classList.contains('processing')) {
      if (attempt > 12) {
        return;
      }

      window.setTimeout(function () {
        submitCart(form, attempt + 1);
      }, 200);
      return;
    }

    var button = form.querySelector('[name="update_cart"]');

    if (!(button instanceof HTMLButtonElement)) {
      return;
    }

    button.disabled = false;
    button.click();
  }

  document.addEventListener('change', function (event) {
    var input = event.target;

    if (!(input instanceof HTMLInputElement) || !input.classList.contains('qty') || input.value === '') {
      return;
    }

    var form = input.closest('form.woocommerce-cart-form');

    if (!(form instanceof HTMLFormElement)) {
      return;
    }

    window.clearTimeout(timer);
    timer = window.setTimeout(function () {
      submitCart(form, 0);
    }, 450);
  });
})();
