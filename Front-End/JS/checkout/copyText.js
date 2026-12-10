function copyText(btn, text) {
    navigator.clipboard.writeText(text);
    btn.innerText = `Copied!`
    btn.style.backgroundColor = "green";
    setTimeout(() => {
        btn.innerText = `Copy`;
        btn.style.backgroundColor = "";
    }, 2000)
}
window.copyText = copyText;
export default copyText;