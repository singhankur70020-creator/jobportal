<div class="chatbot" aria-label="JobifyHub Assistant">
  <header class="chatbot-header">
    <div class="header-left">
      <div class="bot-avatar">
        <i class="fa-regular fa-envelope"></i>
      </div>

      <div class="heading">
        <h3>JobifyHub Assistant</h3>
        <p class="online-status">Online now</p>
      </div>
    </div>

    <button class="close-btn" type="button" aria-label="Close chatbot">
      <i class="fa-solid fa-xmark"></i>
    </button>
  </header>

  <ul class="chatbox">
    <li class="chat incoming">
      <span class="icon">
        <i class="fa-regular fa-envelope"></i>
      </span>

      <div class="message-content">
        <p>
          Hi! Welcome to JobifyHub. I’m your virtual assistant. I can help with
          job searches, company information, registration, and applications.
          How can I help you today?
        </p>

        <div class="categories-container">
          <p class="categories-label">Quick Actions</p>

          <div class="categories-grid">
            <button class="category-btn" data-category="jobs" type="button">
              <i class="fa-solid fa-briefcase"></i>
              <span>Find Jobs</span>
            </button>

            <button class="category-btn" data-category="companies" type="button">
              <i class="fa-solid fa-building"></i>
              <span>Companies</span>
            </button>

            <button class="category-btn" data-category="register" type="button">
              <i class="fa-solid fa-user-plus"></i>
              <span>Register</span>
            </button>

            <button class="category-btn" data-category="apply" type="button">
              <i class="fa-solid fa-file-alt"></i>
              <span>Apply Now</span>
            </button>

            <button class="category-btn" data-category="help" type="button">
              <i class="fa-solid fa-circle-question"></i>
              <span>Help Center</span>
            </button>

            <button class="category-btn" data-category="stats" type="button">
              <i class="fa-solid fa-chart-simple"></i>
              <span>Statistics</span>
            </button>
          </div>
        </div>
      </div>
    </li>
  </ul>

  <div class="chat-input">
    <textarea
      placeholder="Type your message..."
      spellcheck="false"
      required
      rows="1"
    ></textarea>

    <button id="send-btn" class="send-icon" type="button" aria-label="Send message">
      <i class="fa-solid fa-paper-plane"></i>
    </button>
  </div>
</div>

<button class="chatbot-btn" type="button" aria-label="Open chatbot">
  <span class="chat-icon"><i class="fa-brands fa-facebook-messenger"></i></span>
  <span class="close-icon"><i class="fa-solid fa-xmark"></i></span>
</button>