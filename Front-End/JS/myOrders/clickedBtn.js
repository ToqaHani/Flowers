let btns = document.querySelectorAll(".status");
function clickedBtn(status) {
    btns.forEach(btn => {
        if (btn.textContent.trim().toLowerCase() == status) {
            btn.classList.add("active");
        }
        else {
            btn.classList.remove("active");
        }
    });
}
export default clickedBtn;