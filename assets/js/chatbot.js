const chatbotBtn = document.querySelector(".chatbot-btn");
const chatbotCloseBtn = document.querySelector(".close-btn");
const chatArea = document.querySelector(".chatbox");
const chatInput = document.querySelector(".chat-input textarea");
const sendBtn = document.querySelector("#send-btn");

let messages = [];
const API_URL = "./chat_api.php";

const categoryMessages = {
  jobs: "Find jobs",
  companies: "Tell me about companies",
  register: "How do I register?",
  apply: "How do I apply for jobs?",
  help: "I need help",
  stats: "Show me statistics"
};

const formatMessage = (message) => {
  let formatted = message.replace(/\n/g, "<br>");
  formatted = formatted.replace(
    /\[([^\]]+)\]\(([^)]+)\)/g,
    '<a href="$2" target="_blank" style="color: var(--primary-color); text-decoration: underline; word-break: break-all;">$1</a>'
  );
  return formatted;
};

const chatList = (message, className, quickReplies = null, isTyping = false) => {
  const chatLi = document.createElement("li");
  chatLi.classList.add("chat", className);

  if (className === "outgoing") {
    chatLi.innerHTML = `
      <div class="message-content">
        <p>${formatMessage(message)}</p>
      </div>
    `;
    return chatLi;
  }

  chatLi.innerHTML = `
    <span class="icon"><i class="fa-regular fa-envelope"></i></span>
    <div class="message-content">
      <p>
        ${
          isTyping
            ? `<span class="typing-dots"><span></span><span></span><span></span></span>`
            : formatMessage(message)
        }
      </p>
    </div>
  `;

  if (quickReplies && quickReplies.length) {
    const quickReplyContainer = document.createElement("div");
    quickReplyContainer.classList.add("quick-replies");

    quickReplies.forEach((reply) => {
      const button = document.createElement("button");
      button.classList.add("quick-reply-btn");
      button.type = "button";
      button.textContent = reply;

      button.addEventListener("click", () => {
        chatInput.value = reply;
        handleChat();
      });

      quickReplyContainer.appendChild(button);
    });

    chatLi.querySelector(".message-content").appendChild(quickReplyContainer);
  }

  return chatLi;
};

const scrollToBottom = () => {
  chatArea.scrollTop = chatArea.scrollHeight;
};

const generateResponse = async (chatElement) => {
  const messageElement = chatElement.querySelector("p");
  const userMessage = messages[messages.length - 1];

  try {
    const formData = new FormData();
    formData.append("message", userMessage);

    const response = await fetch(API_URL, {
      method: "POST",
      body: formData
    });

    if (!response.ok) {
      throw new Error(`HTTP error! status: ${response.status}`);
    }

    const data = await response.json();

    if (data.error) {
      throw new Error(data.error);
    }

    const botReply = data.message || "I’m here to help.";
    const quickReplies = data.quick_replies || null;

    messageElement.innerHTML = formatMessage(botReply);
    messages.push(botReply);
    addCategoryButtons(chatElement);

    if (quickReplies && quickReplies.length) {
      const quickReplyContainer = document.createElement("div");
      quickReplyContainer.classList.add("quick-replies");

      quickReplies.forEach((reply) => {
        const button = document.createElement("button");
        button.classList.add("quick-reply-btn");
        button.type = "button";
        button.textContent = reply;

        button.addEventListener("click", () => {
          chatInput.value = reply;
          handleChat();
        });

        quickReplyContainer.appendChild(button);
      });

      chatElement.querySelector(".message-content").appendChild(quickReplyContainer);
    }
  } catch (error) {
    console.error("Error:", error);
    messageElement.classList.add("error");

    let errorMessage = "Sorry, I’m unable to respond right now. ";

    if (error.message.includes("JSON")) {
      errorMessage += "There is a response format issue on the server.";
    } else if (error.message.includes("HTTP")) {
      errorMessage += "The server is currently unavailable. Please try again shortly.";
    } else {
      errorMessage += "Please try again or choose one of the quick actions.";
    }

    messageElement.innerHTML = errorMessage;
  } finally {
    scrollToBottom();
  }
};

const handleChat = (message = null) => {
  const userMessage = message || chatInput.value.trim();
  if (!userMessage) return;

  if (!message) {
    chatInput.value = "";
    chatInput.style.height = "52px";
  }

  messages.push(userMessage);

  const outgoingChat = chatList(userMessage, "outgoing");
  chatArea.appendChild(outgoingChat);
  scrollToBottom();

  setTimeout(() => {
    const incomingTyping = chatList("", "incoming", null, true);
    chatArea.appendChild(incomingTyping);
    scrollToBottom();
    generateResponse(incomingTyping);
  }, 500);
};

const initializeCategoryButtons = () => {
  const categoryButtons = document.querySelectorAll(".category-btn");

  categoryButtons.forEach((button) => {
    button.addEventListener("click", () => {
      const category = button.getAttribute("data-category");
      const message = categoryMessages[category];
      if (message) handleChat(message);
    });
  });
};

const addCategoryButtons = (chatElement) => {

  const oldCategories = document.querySelectorAll(".categories-container");
  oldCategories.forEach(el => el.remove());

  const container = document.createElement("div");
  container.classList.add("categories-container");

  const label = document.createElement("p");
  label.classList.add("categories-label");
  label.textContent = "Quick Actions";

  const grid = document.createElement("div");
  grid.classList.add("categories-grid");

  const categories = [
    { key: "jobs", icon: "fa-briefcase", text: "Find Jobs" },
    { key: "companies", icon: "fa-building", text: "Companies" },
    { key: "register", icon: "fa-user-plus", text: "Register" },
    { key: "apply", icon: "fa-file-alt", text: "Apply Now" },
    { key: "help", icon: "fa-circle-question", text: "Help Center" },
    { key: "stats", icon: "fa-chart-simple", text: "Statistics" }
  ];

  categories.forEach(cat => {
    const btn = document.createElement("button");
    btn.classList.add("category-btn");
    btn.setAttribute("data-category", cat.key);

    btn.innerHTML = `
      <i class="fa-solid ${cat.icon}"></i>
      <span>${cat.text}</span>
    `;

    btn.addEventListener("click", () => {
      const message = categoryMessages[cat.key];
      if (message) handleChat(message);
    });

    grid.appendChild(btn);
  });

  container.appendChild(label);
  container.appendChild(grid);

  chatElement.querySelector(".message-content").appendChild(container);
};

const initializeChatbot = () => {
  initializeCategoryButtons();

  chatInput.addEventListener("input", () => {
    chatInput.style.height = "52px";
    chatInput.style.height = `${Math.min(chatInput.scrollHeight, 140)}px`;
  });

  sendBtn.addEventListener("click", () => handleChat());

  chatbotBtn.addEventListener("click", () => {
    const isOpen = document.body.classList.contains("show-chatbot");
    document.body.classList.toggle("show-chatbot");
    chatbotBtn.classList.toggle("active", !isOpen);

    if (!isOpen) {
      setTimeout(() => chatInput.focus(), 250);
    }
  });

  if (chatbotCloseBtn) {
    chatbotCloseBtn.addEventListener("click", () => {
      document.body.classList.remove("show-chatbot");
      chatbotBtn.classList.remove("active");
    });
  }

  chatInput.addEventListener("keydown", (e) => {
    if (e.key === "Enter" && !e.shiftKey) {
      e.preventDefault();
      handleChat();
    }
  });
};

document.addEventListener("DOMContentLoaded", initializeChatbot);