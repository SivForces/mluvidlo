document.addEventListener('DOMContentLoaded', () => {
    const words = ['apple', 'grape', 'peach', 'berry', 'melon']; // Sample word list
    const secretWord = words[Math.floor(Math.random() * words.length)];
    let currentGuess = '';
    let currentRow = 0;

    const board = document.getElementById('board');
    const keyboard = document.getElementById('keyboard');
    const keys = 'abcdefghijklmnopqrstuvwxyz'.split('');

    // Initialize game board
    for (let i = 0; i < 6; i++) {
        const row = document.createElement('div');
        row.classList.add('row');
        row.style.display = 'flex'; // Ensure row is displayed as flex to align tiles properly
        row.style.gap = '10px'; // Adjust the gap between tiles as needed
        for (let j = 0; j < 5; j++) {
            const tile = document.createElement('div');
            tile.className = 'tile';
            tile.setAttribute('data-row', i);
            tile.setAttribute('data-col', j);
            row.appendChild(tile);
        }
        board.appendChild(row);
    }

    // Initialize keyboard
    keys.forEach(key => {
        const keyElement = document.createElement('div');
        keyElement.className = 'key';
        keyElement.textContent = key;
        keyElement.addEventListener('click', () => handleKeyPress(key));
        keyboard.appendChild(keyElement);
    });

    // Add Enter and Backspace keys
    const enterKey = document.createElement('div');
    enterKey.className = 'key';
    enterKey.textContent = 'Enter';
    enterKey.addEventListener('click', handleSubmit);
    keyboard.appendChild(enterKey);

    const backspaceKey = document.createElement('div');
    backspaceKey.className = 'key';
    backspaceKey.textContent = '←';
    backspaceKey.addEventListener('click', handleDelete);
    keyboard.appendChild(backspaceKey);

    document.addEventListener('keydown', (e) => {
        if (e.key >= 'a' && e.key <= 'z') {
            handleKeyPress(e.key);
        } else if (e.key === 'Enter') {
            handleSubmit();
        } else if (e.key === 'Backspace' || e.key === 'Delete') {
            handleDelete();
        }
    });

    function handleKeyPress(key) {
        if (currentGuess.length < 5 && currentRow < 6) {
            currentGuess += key;
            updateBoard();
        }
    }

    function handleDelete() {
        if (currentGuess.length > 0) {
            currentGuess = currentGuess.slice(0, -1);
            updateBoard();
        }
    }

    function handleSubmit() {
        if (currentGuess.length === 5 && currentRow < 6) {
            const rowTiles = document.querySelectorAll(`[data-row="${currentRow}"]`);
            rowTiles.forEach((tile, index) => {
                tile.textContent = currentGuess[index];
                if (currentGuess[index] === secretWord[index]) {
                    tile.classList.add('correct');
                } else if (secretWord.includes(currentGuess[index])) {
                    tile.classList.add('present');
                } else {
                    tile.classList.add('absent');
                }
            });
            if (currentGuess === secretWord) {
                setTimeout(() => alert('Congratulations! You guessed the word.'), 100);
            } else {
                currentRow++;
                currentGuess = '';
                if (currentRow === 6) {
                    setTimeout(() => alert(`Game Over! The word was ${secretWord}`), 100);
                }
            }
        }
    }

    function updateBoard() {
        const rowTiles = document.querySelectorAll(`[data-row="${currentRow}"]`);
        rowTiles.forEach((tile, index) => {
            tile.textContent = currentGuess[index] || '';
        });
    }
});
