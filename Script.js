function processPayment(event) {
            event.preventDefault();
            alert("Processing Payment... Please wait.");
            alert("Payment Successful! Your reservation is confirmed.");
            window.location.href = "Home.html";
        }