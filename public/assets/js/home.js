document.addEventListener('DOMContentLoaded', function() {

    $btnRooms = document.getElementById('btn-rooms');
    const btnMenu = document.getElementById('btn-hamburger');
    const Sidebar = document.getElementById('sidebar');

    btnMenu.addEventListener('click', function() {
        console.log('Hamburger menu clicked');
        Sidebar.classList.toggle('left-[0%]');
        if(Sidebar.classList.contains('left-[0%]')) {
            Sidebar.classList.remove('left-[-100%]');
        } else {
            Sidebar.classList.add('left-[-100%]');
        }
    });



// console.log('Home page loaded');

});