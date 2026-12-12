<?php
require_once 'config.php';
kotelezo_bejelentkezes();
?>
<!DOCTYPE html>
<html lang="hu">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Konyhai visszaszámláló - VitaChef</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f4f7f6;
            color: #333;
            margin: 0;
            padding: 20px;
        }
        .container {
            max-width: 720px;
            margin: 30px auto;
            background: #ffffff;
            padding: 35px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }
        .top-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid #e0e0e0;
            padding-bottom: 16px;
            margin-bottom: 28px;
            flex-wrap: wrap;
            gap: 12px;
        }
        h1 {
            color: #2e7d32;
            margin: 0;
            font-size: 1.7rem;
        }
        .back-btn {
            background-color: #757575;
            color: #ffffff;
            padding: 8px 14px;
            border-radius: 6px;
            text-decoration: none;
            font-weight: bold;
            font-size: 0.9rem;
        }
        .back-btn:hover {
            background-color: #616161;
        }
        .time-inputs {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 14px;
            margin-bottom: 18px;
        }
        .input-group label {
            display: block;
            font-weight: bold;
            margin-bottom: 6px;
            color: #555;
            text-align: center;
        }
        .input-group input {
            width: 100%;
            padding: 12px;
            font-size: 1.2rem;
            text-align: center;
            border: 2px solid #c8e6c9;
            border-radius: 8px;
            box-sizing: border-box;
        }
        .input-group input:focus {
            outline: none;
            border-color: #2e7d32;
        }
        .presets {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            justify-content: center;
            margin-bottom: 24px;
        }
        .preset-btn {
            background-color: #e8f5e9;
            color: #1b5e20;
            border: 1px solid #81c784;
            padding: 8px 14px;
            border-radius: 6px;
            font-weight: bold;
            cursor: pointer;
        }
        .preset-btn:hover {
            background-color: #c8e6c9;
        }
        .display-box {
            background-color: #f1f8e9;
            border: 2px solid #a5d6a7;
            border-radius: 12px;
            padding: 28px 16px;
            text-align: center;
            margin-bottom: 24px;
            transition: background-color 0.25s ease, border-color 0.25s ease;
        }
        .display-box.finished {
            background-color: #ffebee;
            border-color: #e53935;
            animation: pulse 0.8s infinite alternate;
        }
        @keyframes pulse {
            from { transform: scale(1); }
            to { transform: scale(1.015); }
        }
        .countdown {
            font-size: 3.4rem;
            font-weight: bold;
            letter-spacing: 3px;
            color: #1b5e20;
            font-variant-numeric: tabular-nums;
        }
        .display-box.finished .countdown {
            color: #c62828;
        }
        .status-text {
            margin-top: 8px;
            font-size: 1rem;
            color: #555;
            font-weight: 600;
        }
        .controls {
            display: flex;
            gap: 12px;
            justify-content: center;
            flex-wrap: wrap;
        }
        .btn {
            padding: 12px 20px;
            border: none;
            border-radius: 8px;
            font-size: 1rem;
            font-weight: bold;
            cursor: pointer;
            color: #ffffff;
        }
        .btn-start { background-color: #2e7d32; }
        .btn-start:hover { background-color: #1b5e20; }
        .btn-pause { background-color: #ef6c00; }
        .btn-pause:hover { background-color: #e65100; }
        .btn-reset { background-color: #546e7a; }
        .btn-reset:hover { background-color: #37474f; }
        .btn-stop-sound { background-color: #d32f2f; display: none; }
        .btn-stop-sound:hover { background-color: #b71c1c; }
        .sound-option {
            margin-top: 18px;
            text-align: center;
            font-size: 0.95rem;
            color: #555;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="top-bar">
            <h1>⏱️ Konyhai visszaszámláló</h1>
            <a href="index.php" class="back-btn">&larr; Vissza a Főmenühöz</a>
        </div>

        <div class="time-inputs">
            <div class="input-group">
                <label for="hoursInput">Óra</label>
                <input type="number" id="hoursInput" min="0" max="99" value="0">
            </div>
            <div class="input-group">
                <label for="minutesInput">Perc</label>
                <input type="number" id="minutesInput" min="0" max="59" value="5">
            </div>
            <div class="input-group">
                <label for="secondsInput">Másodperc</label>
                <input type="number" id="secondsInput" min="0" max="59" value="0">
            </div>
        </div>

        <div class="presets">
            <button type="button" class="preset-btn" onclick="addTime(0, 1, 0)">+1 perc</button>
            <button type="button" class="preset-btn" onclick="addTime(0, 5, 0)">+5 perc</button>
            <button type="button" class="preset-btn" onclick="addTime(0, 10, 0)">+10 perc</button>
            <button type="button" class="preset-btn" onclick="setExactTime(0, 3, 0)">3 perc (lágy tojás)</button>
            <button type="button" class="preset-btn" onclick="setExactTime(0, 15, 0)">15 perc</button>
        </div>

        <div id="displayBox" class="display-box">
            <div id="countdownDisplay" class="countdown">00:05:00</div>
            <div id="statusText" class="status-text">Állítsd be az időt, majd nyomd meg az Indítás gombot.</div>
        </div>

        <div class="controls">
            <button type="button" id="startBtn" class="btn btn-start" onclick="startTimer()">Indítás</button>
            <button type="button" id="pauseBtn" class="btn btn-pause" onclick="pauseTimer()">Szünet</button>
            <button type="button" id="resetBtn" class="btn btn-reset" onclick="resetTimer()">Visszaállítás</button>
            <button type="button" id="stopSoundBtn" class="btn btn-stop-sound" onclick="stopAlarm()">Hang leállítása</button>
        </div>

        <div class="sound-option">
            <label>
                <input type="checkbox" id="repeatAlarm" checked>
                Hangjelzés ismétlése lejáratkor (a leállításig)
            </label>
        </div>
    </div>

    <script>
        const hoursInput = document.getElementById('hoursInput');
        const minutesInput = document.getElementById('minutesInput');
        const secondsInput = document.getElementById('secondsInput');
        const countdownDisplay = document.getElementById('countdownDisplay');
        const displayBox = document.getElementById('displayBox');
        const statusText = document.getElementById('statusText');
        const stopSoundBtn = document.getElementById('stopSoundBtn');
        const repeatAlarmCheckbox = document.getElementById('repeatAlarm');

        let remainingSeconds = 300;
        let timerInterval = null;
        let alarmInterval = null;
        let audioCtx = null;

        function getInputTotalSeconds() {
            const h = Math.max(0, Math.min(99, parseInt(hoursInput.value, 10) || 0));
            const m = Math.max(0, Math.min(59, parseInt(minutesInput.value, 10) || 0));
            const s = Math.max(0, Math.min(59, parseInt(secondsInput.value, 10) || 0));
            hoursInput.value = h;
            minutesInput.value = m;
            secondsInput.value = s;
            return h * 3600 + m * 60 + s;
        }

        function formatSeconds(totalSec) {
            const safeSec = Math.max(0, Math.floor(totalSec));
            const h = Math.floor(safeSec / 3600);
            const m = Math.floor((safeSec % 3600) / 60);
            const s = safeSec % 60;
            return [h, m, s].map(v => String(v).padStart(2, '0')).join(':');
        }

        function updateDisplay() {
            countdownDisplay.textContent = formatSeconds(remainingSeconds);
            document.title = formatSeconds(remainingSeconds) + ' - VitaChef Stopper';
        }

        function syncFromInputs() {
            if (timerInterval !== null) return;
            stopAlarm();
            displayBox.classList.remove('finished');
            remainingSeconds = getInputTotalSeconds();
            updateDisplay();
            statusText.textContent = remainingSeconds > 0
                ? 'Készen áll az indításra.'
                : 'Adj meg legalább 1 másodpercet a visszaszámláláshoz.';
        }

        function addTime(hAdd, mAdd, sAdd) {
            pauseTimer();
            stopAlarm();
            displayBox.classList.remove('finished');
            const current = timerInterval === null && remainingSeconds > 0 ? remainingSeconds : getInputTotalSeconds();
            const nextTotal = Math.min(99 * 3600 + 59 * 60 + 59, current + hAdd * 3600 + mAdd * 60 + sAdd);
            hoursInput.value = Math.floor(nextTotal / 3600);
            minutesInput.value = Math.floor((nextTotal % 3600) / 60);
            secondsInput.value = nextTotal % 60;
            remainingSeconds = nextTotal;
            updateDisplay();
            statusText.textContent = 'Idő hozzáadva. Készen áll az indításra.';
        }

        function setExactTime(h, m, s) {
            pauseTimer();
            stopAlarm();
            displayBox.classList.remove('finished');
            hoursInput.value = h;
            minutesInput.value = m;
            secondsInput.value = s;
            remainingSeconds = h * 3600 + m * 60 + s;
            updateDisplay();
            statusText.textContent = 'Idő beállítva. Készen áll az indításra.';
        }

        function playBeepPattern() {
            try {
                if (!audioCtx) {
                    const AudioContextClass = window.AudioContext || window.webkitAudioContext;
                    audioCtx = new AudioContextClass();
                }
                if (audioCtx.state === 'suspended') {
                    audioCtx.resume();
                }

                const now = audioCtx.currentTime;
                const notes = [0, 0.25, 0.5];
                notes.forEach(offset => {
                    const osc = audioCtx.createOscillator();
                    const gain = audioCtx.createGain();
                    osc.type = 'sine';
                    osc.frequency.setValueAtTime(880, now + offset);

                    gain.gain.setValueAtTime(0.001, now + offset);
                    gain.gain.exponentialRampToValueAtTime(0.25, now + offset + 0.02);
                    gain.gain.exponentialRampToValueAtTime(0.001, now + offset + 0.2);

                    osc.connect(gain);
                    gain.connect(audioCtx.destination);

                    osc.start(now + offset);
                    osc.stop(now + offset + 0.21);
                });
            } catch (e) {
                console.warn('Hangjelzés nem indítható:', e);
            }
        }

        function triggerAlarm() {
            displayBox.classList.add('finished');
            statusText.textContent = 'Lejárt az idő!';
            stopSoundBtn.style.display = 'inline-block';
            playBeepPattern();

            if (repeatAlarmCheckbox.checked) {
                alarmInterval = setInterval(playBeepPattern, 1300);
            }
        }

        function stopAlarm() {
            if (alarmInterval !== null) {
                clearInterval(alarmInterval);
                alarmInterval = null;
            }
            stopSoundBtn.style.display = 'none';
        }

        function startTimer() {
            stopAlarm();
            if (timerInterval !== null) return;

            if (remainingSeconds <= 0) {
                remainingSeconds = getInputTotalSeconds();
            }
            if (remainingSeconds <= 0) {
                statusText.textContent = 'Kérlek állíts be legalább 1 másodpercet!';
                return;
            }

            displayBox.classList.remove('finished');
            updateDisplay();
            statusText.textContent = 'Visszaszámlálás folyamatban...';

            timerInterval = setInterval(() => {
                remainingSeconds--;
                updateDisplay();

                if (remainingSeconds <= 0) {
                    remainingSeconds = 0;
                    updateDisplay();
                    clearInterval(timerInterval);
                    timerInterval = null;
                    triggerAlarm();
                }
            }, 1000);
        }

        function pauseTimer() {
            if (timerInterval !== null) {
                clearInterval(timerInterval);
                timerInterval = null;
                statusText.textContent = 'Szüneteltetve.';
            }
        }

        function resetTimer() {
            pauseTimer();
            stopAlarm();
            displayBox.classList.remove('finished');
            remainingSeconds = getInputTotalSeconds();
            updateDisplay();
            statusText.textContent = 'Visszaállítva a beállított időre.';
        }

        hoursInput.addEventListener('change', syncFromInputs);
        minutesInput.addEventListener('change', syncFromInputs);
        secondsInput.addEventListener('change', syncFromInputs);

        syncFromInputs();
    </script>
</body>
</html>