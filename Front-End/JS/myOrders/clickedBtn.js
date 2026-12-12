const buttons = document.querySelectorAll(".status");

function clickedBtn(status) {

    buttons.forEach(button => {

        const buttonStatus = button.textContent.trim().toLowerCase();

        if (buttonStatus === status.toLowerCase()) {
            button.classList.add("active");
        } else {
            button.classList.remove("active");
        }

    });
}

export default clickedBtn;