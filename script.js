$(function(){
  const \$form = $('#appForm');
  const \$response = $('#responseArea');

  // Simple client-side validation and optional AJAX submit
  \$form.on('submit', function(e){
    // let the browser do required validations; we also run a couple checks
    const name = $('#fullname').val().trim();
    const email = $('#email').val().trim();

    if(!name || !email){
      alert('Please fill required fields.');
      e.preventDefault();
      return;
    }

    // If you want AJAX submit instead of full page load, uncomment below
    // and ensure submit.php returns the fully formatted HTML fragment.

    /*
    e.preventDefault();
    $.ajax({
      url: \$form.attr('action'),
      method: 'POST',
      data: \$form.serialize(),
      success: function(html){
        \$response.html(html).removeClass('hidden');
        // scroll to result
        $('html,body').animate({scrollTop: \$response.offset().top - 20}, 400);
      },
      error: function(){ alert('Server error — try again'); }
    });
    */

    // otherwise let PHP render a new page on submit
  });
});