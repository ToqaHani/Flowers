// Logout
async function logout() {
    try {
        const response = await fetch(
            "http://127.0.0.1:8000/Back-End/server.php?action=logout",
            {
                method: "POST",
                credentials: "include"
            }
        );

        const result = await response.json();

        if (!response.ok) {
            throw new Error(result.message || "Logout failed.");
        }

        window.location.href = "auth.php?tab=login";

    } catch (error) {
        console.error("Logout Error:", error);
        alert("Something went wrong. Please try again.");
    }
}