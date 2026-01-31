$(document).ready(function () {
  $('.sidebar-toggler').click(function (e) { 
    e.preventDefault();
    $('body').toggleClass('sidebar-active');
  });
  $('.sidebar-overlay').click(function (e) { 
    e.preventDefault();
    $('body').removeClass('sidebar-active');
  });
});