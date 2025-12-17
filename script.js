function sendData() {
    const text = document.getElementById("userText").value;
    const action = document.getElementById("action").value;
    const output = document.getElementById("output");
    const loading = document.getElementById("loading");

    if (text.trim() === "") {
        alert("Please enter some text");
        return;
    }

    loading.innerText = "Processing...";
    output.innerText = "";

    fetch("api.php", {
        method: "POST",
        headers: {
            "Content-Type": "application/json"
        },
        body: JSON.stringify({
            text: text,
            action: action
        })
    })
    .then(response => response.json())
    .then(data => {
        loading.innerText = "";
        output.innerText = data.result;
    })
    .catch(error => {
        loading.innerText = "";
        output.innerText = "Error occurred!";
    });
}
