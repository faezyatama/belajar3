const menuItems = document.querySelectorAll('.menu-item');
menuItems.forEach(item => item.addEventListener('click', handleMenuItemClick));

function handleMenuItemClick() {
    menuItems.forEach(item => item.classList.remove('active'));

    this.classList.add('active');
    // console.log( this.id)
    const itemId = this.id;
    localStorage.setItem('activeMenuItem', itemId);
}



// Check if there's an active menu item stored in local storage
const activeMenuItem = localStorage.getItem('activeMenuItem');
if (activeMenuItem) {
    const activeItem = document.getElementById(activeMenuItem);
    if (activeItem) {
        activeItem.classList.add('active');
    }
}

