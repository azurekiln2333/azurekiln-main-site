/**
* 切换元素的可见性
* @param {HTMLElement} element - 要切换可见性的元素
*/
function toggleDisplay(element) {
    if (element.style.display == 'inline') {
        element.style.display = 'none';
    } else {
        element.style.display = 'inline';
    }
}