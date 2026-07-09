// JavaScript to handle the sidebar display
const productsServicesLink = document.getElementById('products-services-link');
const servicesSidebar = document.getElementById('services-sidebar');
const closeSidebar = document.getElementById('close-sidebar');

// Show the sidebar when "Products & Services" is clicked
productsServicesLink.addEventListener('click', (event) => {
    event.preventDefault(); // Prevent default link behavior
    servicesSidebar.style.left = '0'; // Slide the sidebar in
});

// Close the sidebar when the close button is clicked
closeSidebar.addEventListener('click', () => {
    servicesSidebar.style.left = '-300px'; // Slide the sidebar out
});

// Close the sidebar when clicking outside of the sidebar
window.addEventListener('click', (event) => {
    if (event.target === servicesSidebar) {
        servicesSidebar.style.left = '-300px'; // Slide the sidebar out
    }
});
/*Dropdown Menu*/
$('.dropdown').click(function () {
    $(this).attr('tabindex', 1).focus();
    $(this).toggleClass('active');
    $(this).find('.dropdown-menu').slideToggle(300);
});
$('.dropdown').focusout(function () {
    $(this).removeClass('active');
    $(this).find('.dropdown-menu').slideUp(300);
});
$('.dropdown .dropdown-menu li').click(function () {
    $(this).parents('.dropdown').find('span').text($(this).text());
    $(this).parents('.dropdown').find('input').attr('value', $(this).attr('id'));
});
/*End Dropdown Menu*/


$('.dropdown-menu li').click(function () {
var input = '<strong>' + $(this).parents('.dropdown').find('input').val() + '</strong>',
  msg = '<span class="msg">Hidden input value: ';
$('.msg').html(msg + input + '</span>');
}); 



// -----Home href---
document.querySelector('a[href="#"]').addEventListener('click', function(e) {
    e.preventDefault();
});


// -------Facility----

function revealOnScroll() {
    const section = document.querySelector('.facilities-section');
    const sectionPosition = section.getBoundingClientRect().top;
    const screenPosition = window.innerHeight / 1.3;

    if (sectionPosition < screenPosition) {
        section.classList.add('active');
    }
}

window.addEventListener('scroll', revealOnScroll);
