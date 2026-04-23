document.addEventListener("DOMContentLoaded", () => {
  const 
  form = document.querySelector("form.rhythmz-refund-form"),
  submit = form.querySelector("#submit");

  if (!submit) return;

  submit.addEventListener("click", (e) => {
    const dryRunCheckbox = form.querySelector('input[name="dry_run"]');
    const retryFailedCheckbox = form.querySelector(
      'input[name="retry_failed"]',
    );

    let message = "Are you sure you want to refund tickets for this event?";

    if (
      dryRunCheckbox &&
      dryRunCheckbox.checked &&
      retryFailedCheckbox &&
      retryFailedCheckbox.checked
    ) {
      message = "DRY RUN & Retry Failed: No real refunds will occur. Continue?";
    } else if (dryRunCheckbox && dryRunCheckbox.checked) {
      message = "DRY RUN: No real refunds will be processed. Continue?";
    } else if (retryFailedCheckbox && retryFailedCheckbox.checked) {
      message = "Retrying failed refunds only. Continue?";
    } else {
      message =
        "WARNING: This will refund ALL tickets for this event. Continue?";
    }

    const confirmed = confirm(message);

    if (!confirmed) {
      e.preventDefault(); // Stop form submission if user cancels
    }
  });
});
