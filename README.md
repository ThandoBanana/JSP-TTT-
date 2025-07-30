# Tic Tac Toe with Authentication

A fully functional web-based Tic Tac Toe game built using HTML, CSS, and JavaScript. The game supports user **registration**, **login**, **password recovery**, **score recording**, **win tracking**, and a **leaderboard**, all without a backend—using `localStorage` for persistence.

## 🚀 Features

- 🔐 **User Authentication**
  - Register and login for both Player X and Player O
  - Password reset functionality
  - Duplicate username prevention
  - User logout option

- 🎮 **Two-Player Game**
  - Classic 3x3 Tic Tac Toe grid
  - Turn-based play between Player X and Player O
  - Real-time status updates (whose turn, win, or draw)

- 🏆 **Score Tracking**
  - Record game results (win or draw)
  - Maintain win count per user
  - Display recent results with player usernames

- 📊 **Leaderboard**
  - Dynamic leaderboard showing top players by number of wins

- 💾 **Persistent Storage**
  - Users and scores stored in browser `localStorage` for session persistence

## 📁 Project Structure
tic-tac-toe-auth/
│
├── index.html # Main game and interface logic
└── README.md # Project description and usage


## 🛠 Technologies Used

- HTML5
- CSS3 (Flexbox, gradients, custom styles)
- JavaScript (DOM manipulation, localStorage)

## 🧪 How to Use

1. Clone or download the repository.
2. Open `index.html` in any modern web browser.
3. Register or log in both Player X and Player O.
4. Click "Start Game" to begin.
5. Play the game and record the result.
6. View the scores and leaderboard.

## 📌 Notes

- Data is stored **locally**; clearing browser cache or switching devices will reset all stored users and scores.
- Ensure usernames for Player X and Player O are **distinct**.
- All passwords are stored as plain text in `localStorage` (for learning/demo purposes only).

## 📄 License

This project is open-source and free to use for learning or personal development.

---
