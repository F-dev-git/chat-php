const chatContainer = document.getElementById('chat-container');
const chatMessages = document.getElementById('chat-messages');

function fetchMessages() {
  // Make an AJAX request to a PHP script that retrieves messages
  fetch('getMessages.php')
    .then(response => response.json())  // Parse JSON response
    .then(data => {
      // Clear existing messages (optional)
      chatMessages.innerHTML = '';

      // Loop through messages and create elements
      data.messages.forEach(message => {
        const messageElement = document.createElement('li');
        messageElement.classList.add('chat-message');
        messageElement.innerHTML = `
          <span class="chat-message-username">${message.utilisateur_id}</span>: 
          <span class="chat-message-text">${message.message}</span>
        `;
        chatMessages.appendChild(messageElement);
      });
    })
    .catch(error => console.error(error));  // Handle errors
}

// Call fetchMessages on page load and potentially at intervals
fetchMessages();
setInterval(fetchMessages, 5000); // Example: fetch every 5 seconds
