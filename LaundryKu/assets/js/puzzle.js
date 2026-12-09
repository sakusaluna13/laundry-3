(() => {
  const boardEl = document.getElementById('puzzleBoard');
  const form = document.getElementById('puzzleClaimForm');
  if (!boardEl || !form) return;

  let board = [...window.LK_PUZZLE_INITIAL];
  const size = Number(window.LK_PUZZLE_SIZE || 3);
  const count = size * size;
  let moves = 0;
  const moveHistory = [];
  let seconds = 0;
  let timer = null;
  let started = false;
  const movesEl = document.getElementById('puzzleMoves');
  const timerEl = document.getElementById('puzzleTimer');
  const claimButton = document.getElementById('puzzleClaim');
  const phoneInput = document.getElementById('puzzlePhone');
  const boardInput = document.getElementById('puzzleBoardValue');
  const historyInput = document.getElementById('puzzleMoveHistory');
  const goal = [...Array.from({length: count - 1}, (_, i) => i + 1), 0];

  const isSolved = () => board.every((value, index) => value === goal[index]);
  const formatTime = value => `${String(Math.floor(value / 60)).padStart(2, '0')}:${String(value % 60).padStart(2, '0')}`;
  const startTimer = () => {
    if (started) return;
    started = true;
    timer = window.setInterval(() => {
      seconds += 1;
      timerEl.textContent = formatTime(seconds);
    }, 1000);
  };
  const render = () => {
    boardEl.innerHTML = '';
    boardEl.style.gridTemplateColumns = `repeat(${size}, minmax(0, 1fr))`;
    boardEl.style.maxWidth = size === 4 ? '520px' : '480px';
    board.forEach((value, position) => {
      const tile = document.createElement('button');
      tile.type = 'button';
      tile.className = `puzzle-tile${value === 0 ? ' empty' : ''}`;
      tile.dataset.position = String(position);
      tile.setAttribute('aria-label', value === 0 ? 'Kotak kosong' : `Potongan ${value}`);
      if (value !== 0) {
        const emoji = ['🧺', '🫧', '👕', '🧴', '🧦', '🧼', '👖', '✨', '🧽', '🪣', '🧥', '🧻', '🧺', '🫧', '👚'][value - 1];
        const icon = document.createElement('span');
        icon.className = 'tile-emoji';
        icon.textContent = emoji;
        const number = document.createElement('small');
        number.textContent = String(value);
        tile.append(icon, number);
        tile.addEventListener('click', () => move(position));
      }
      boardEl.appendChild(tile);
    });
    movesEl.textContent = String(moves);
    if (isSolved()) {
      window.clearInterval(timer);
      boardEl.querySelectorAll('.puzzle-tile').forEach(tile => tile.classList.add('solved'));
      claimButton.disabled = false;
      claimButton.textContent = '🎉 Puzzle selesai — klaim voucher';
      boardInput.value = JSON.stringify(board);
      historyInput.value = JSON.stringify(moveHistory);
    } else {
      claimButton.disabled = true;
      claimButton.textContent = '🎁 Selesaikan puzzle untuk klaim voucher';
      boardInput.value = '';
      historyInput.value = ''; 
    }
  };
  const move = position => {
    const empty = board.indexOf(0);
    const row = Math.floor(position / size), col = position % size;
    const emptyRow = Math.floor(empty / size), emptyCol = empty % size;
    if (Math.abs(row - emptyRow) + Math.abs(col - emptyCol) !== 1 || isSolved()) return;
    startTimer();
    [board[position], board[empty]] = [board[empty], board[position]];
    moveHistory.push(position);
    moves += 1;
    render();
  };

  document.getElementById('puzzleReset')?.addEventListener('click', () => {
    window.location.href = window.LK_PUZZLE_URL + '&new=1';
  });
  claimButton.addEventListener('click', () => {
    if (!isSolved()) return;
    if (!phoneInput.value.trim()) {
      phoneInput.focus();
      phoneInput.reportValidity();
      return;
    }
    if (!phoneInput.checkValidity()) {
      phoneInput.reportValidity();
      return;
    }
    form.submit();
  });
  render();
})();
