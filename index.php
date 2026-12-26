<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<title>MindBot Turbo Race — Class 6 to 10 Educational Car Racing</title>
<meta name="description" content="Play, Learn &amp; Race — a free educational car racing game for Class 6 to 10 students in Nepal. Maths, Science, Computer and Nepal GK. Solo vs Bot or 2–4 friends.">
<meta name="theme-color" content="#0b1026">
<meta property="og:title" content="MindBot Turbo Race">
<meta property="og:description" content="Play, Learn &amp; Race — Class 6 to 10 Educational Car Racing">
<meta property="og:url" content="https://car.gangabhandari.com.np/">
<link rel="canonical" href="https://car.gangabhandari.com.np/">
<link rel="icon" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'%3E%3Ctext y='.9em' font-size='90'%3E%F0%9F%8F%8E%EF%B8%8F%3C/text%3E%3C/svg%3E">
<style>
:root{
  --bg:#0b1026; --panel:#151c3f; --panel2:#1e2757; --line:#2f3a78;
  --text:#eef1ff; --muted:#a9b2dd; --accent:#ffcc33; --accent2:#ff5a5f;
  --ok:#2ecc71; --bad:#ff5a5f; --radius:16px;
}
*{box-sizing:border-box;margin:0;padding:0}
[hidden]{display:none !important}
html{-webkit-text-size-adjust:100%}
body{
  font-family:system-ui,-apple-system,"Segoe UI",Roboto,"Noto Sans","Noto Sans Devanagari",sans-serif;
  background:radial-gradient(1200px 600px at 50% -10%,#25307a 0%,var(--bg) 60%) fixed,var(--bg);
  color:var(--text);min-height:100vh;line-height:1.5;
}
button,select,input{font:inherit;color:inherit}
button{cursor:pointer;touch-action:manipulation}
button:focus-visible,select:focus-visible,input:focus-visible,a:focus-visible{outline:3px solid var(--accent);outline-offset:2px}
.wrap{max-width:980px;margin:0 auto;padding:14px}

header.top{display:flex;justify-content:space-between;align-items:center;gap:8px}
.brand{font-weight:800;letter-spacing:.3px}
.brand span{color:var(--accent)}
.icon-btn{background:var(--panel);border:1px solid var(--line);border-radius:999px;padding:6px 14px;font-size:.9rem}

.hero{text-align:center;padding:26px 0 18px}
.hero h1{
  font-size:clamp(2rem,7vw,3.8rem);font-style:italic;font-weight:900;line-height:1.1;
  background:linear-gradient(90deg,var(--accent),#ff8a3d,var(--accent2));
  -webkit-background-clip:text;background-clip:text;color:transparent;padding:0 6px;
}
.hero p{color:var(--muted);font-size:clamp(.95rem,2.6vw,1.2rem);margin-top:6px}
.road-strip{position:relative;height:64px;margin-top:16px;border-radius:12px;background:#262b3d;overflow:hidden}
.road-strip::before{
  content:"";position:absolute;left:0;right:-80px;top:31px;height:3px;
  background:repeating-linear-gradient(90deg,#fff 0 34px,transparent 34px 80px);
  animation:road .6s linear infinite;
}
.road-strip svg{position:absolute;width:74px;bottom:6px;left:12%;animation:bob .35s ease-in-out infinite alternate}
.road-strip svg+svg{left:auto;right:14%;bottom:26px;animation-delay:.15s}
@keyframes road{to{transform:translateX(-80px)}}
@keyframes bob{to{transform:translateY(-2px)}}

.cards{display:grid;grid-template-columns:repeat(2,1fr);gap:14px}
.card{
  text-align:left;background:linear-gradient(160deg,var(--panel2),var(--panel));
  border:2px solid var(--line);border-radius:var(--radius);padding:18px;transition:transform .15s,border-color .15s;
}
.card:hover{transform:translateY(-3px);border-color:var(--accent)}
.card .emoji{font-size:2rem;display:block}
.card strong{display:block;font-size:1.15rem}
.card small{color:var(--muted);font-size:.92rem}

.panel{background:var(--panel);border:1px solid var(--line);border-radius:var(--radius);padding:18px;margin-top:14px}
.panel h2{font-size:1.3rem;margin-bottom:8px}
label.field,.field-title{display:block;font-weight:700;margin:14px 0 6px}
.chips{display:flex;flex-wrap:wrap;gap:8px}
.chip{background:var(--panel2);border:2px solid var(--line);border-radius:12px;padding:9px 14px}
.chip[aria-pressed="true"]{background:var(--accent);border-color:var(--accent);color:#151515;font-weight:700}
select,input[type=text]{width:100%;background:var(--bg);border:2px solid var(--line);border-radius:10px;padding:10px}
.player-row{display:flex;align-items:center;gap:10px;margin-bottom:8px}
.player-row svg{width:56px;flex:none}
.actions{display:flex;gap:10px;margin-top:18px;flex-wrap:wrap}
.btn{border:0;border-radius:12px;padding:12px 20px;font-weight:800;background:var(--panel2);border:2px solid var(--line)}
.btn.primary{background:linear-gradient(90deg,var(--accent),#ff8a3d);border-color:transparent;color:#161616;flex:1;min-width:180px}
.btn.danger{border-color:var(--bad);color:#ffd2d3}

/* Race */
.race-bar{display:flex;justify-content:space-between;align-items:center;gap:8px;margin:10px 0 8px;color:var(--muted);font-size:.9rem}
.track{background:#262b3d;border:3px solid #444c6e;border-radius:14px;overflow:hidden}
.lane{position:relative;height:62px;border-bottom:2px dashed #5b6387}
.lane:last-child{border-bottom:0}
.lane.active{background:rgba(255,204,51,.13)}
.lane-label{position:absolute;left:8px;top:2px;font-size:.75rem;font-weight:700;z-index:1;text-shadow:0 1px 3px #000;white-space:nowrap}
.finish{
  position:absolute;top:0;bottom:0;right:8px;width:22px;
  background:conic-gradient(#fff 25%,#111 0 50%,#fff 0 75%,#111 0) 0 0/22px 22px;
}
.car{position:absolute;bottom:4px;width:72px;left:6px;transition:left .8s cubic-bezier(.2,.8,.3,1)}
.car.smooth{transition:none}
.car svg{display:block;width:100%}
.flame{position:absolute;right:96%;bottom:6px;width:34px;height:16px;opacity:0;transform-origin:right center;
  background:linear-gradient(270deg,#fff,#ffd633 30%,#ff6a00 65%,transparent);border-radius:50% 0 0 50%}
.car.boost .flame{opacity:1;animation:flame .12s linear infinite alternate}
.car.boost svg{animation:bob .1s linear infinite alternate}
.car.skid svg{animation:skid .5s ease-in-out}
@keyframes flame{from{transform:scaleX(.7)}to{transform:scaleX(1.35)}}
@keyframes skid{25%{transform:rotate(-9deg)}75%{transform:rotate(9deg)}}

.qbox{position:relative}
.qmeta{display:flex;justify-content:space-between;gap:8px;flex-wrap:wrap;font-size:.85rem;color:var(--muted)}
.turn{font-weight:800;color:var(--text)}
.timer{height:8px;background:var(--bg);border-radius:9px;overflow:hidden;margin:8px 0 12px}
.timer i{display:block;height:100%;width:100%;background:var(--ok);transform-origin:left}
.timer i.low{background:var(--bad)}
.question{font-size:clamp(1.05rem,3.4vw,1.35rem);font-weight:700}
.question-np{color:var(--muted);margin-top:2px}
.options{display:grid;grid-template-columns:1fr 1fr;gap:10px;margin-top:14px}
.opt{display:flex;gap:10px;align-items:center;text-align:left;background:var(--panel2);border:2px solid var(--line);border-radius:12px;padding:12px;min-height:56px;overflow-wrap:anywhere}
.opt b{flex:none;width:28px;height:28px;border-radius:50%;background:var(--bg);display:grid;place-items:center;font-size:.85rem}
.opt:not(:disabled):hover{border-color:var(--accent)}
.opt:disabled{cursor:default}
.opt.correct{background:#135c36;border-color:var(--ok)}
.opt.wrong{background:#6b1f29;border-color:var(--bad)}
.feedback{min-height:1.6em;margin-top:10px;font-weight:700;text-align:center}
.ready{text-align:center;padding:12px 0}
.ready svg{width:130px}
.ready h2{margin:6px 0}
.ready p{color:var(--muted)}
.ready .btn{margin-top:14px;min-width:200px}
.countdown{position:fixed;inset:0;display:grid;place-items:center;background:rgba(5,8,22,.65);z-index:30}
.countdown span{font-size:clamp(5rem,25vw,10rem);font-weight:900;color:var(--accent);animation:pop .8s ease-out}
@keyframes pop{from{transform:scale(1.7);opacity:0}}

/* Results */
.podium{display:grid;grid-template-columns:repeat(3,1fr);gap:8px;align-items:end;margin-top:18px}
.place{text-align:center;min-width:0}
.place svg{width:min(100px,100%)}
.place .who{font-weight:800;overflow-wrap:anywhere}
.block{border-radius:12px 12px 0 0;font-size:2rem;font-weight:900;color:#1a1a1a;display:grid;place-items:center;animation:rise .7s ease-out both}
.p1 .block{height:130px;background:linear-gradient(#ffe27a,#d9a400)}
.p2 .block{height:95px;background:linear-gradient(#eef1f5,#9aa4b5)}
.p3 .block{height:70px;background:linear-gradient(#f0b27a,#a9652b)}
@keyframes rise{from{height:0;opacity:0}}
.table-wrap{overflow-x:auto;margin-top:12px}
table{width:100%;border-collapse:collapse;font-size:.9rem}
th,td{padding:8px 10px;text-align:left;border-bottom:1px solid var(--line);white-space:nowrap}
th{color:var(--accent)}

/* Modals */
.overlay{position:fixed;inset:0;background:rgba(4,6,18,.8);z-index:40;display:flex;align-items:center;justify-content:center;padding:12px}
.modal{background:var(--panel);border:2px solid var(--line);border-radius:var(--radius);width:min(760px,100%);max-height:90vh;overflow:auto;padding:18px}
.modal.small{width:min(420px,100%)}
.modal-head{display:flex;justify-content:space-between;align-items:center;gap:8px;margin-bottom:8px}
.modal h3{margin:14px 0 4px;color:var(--accent)}
.modal ul{padding-left:20px}
.history{list-style:none;padding:0 !important}
.history li{background:var(--panel2);border-radius:10px;padding:8px 12px;margin-top:8px;font-size:.9rem;overflow-wrap:anywhere}
.muted{color:var(--muted)}
.confetti{position:fixed;top:-12px;width:9px;height:14px;z-index:20;pointer-events:none;animation:fall linear forwards}
@keyframes fall{to{transform:translateY(110vh) rotate(720deg)}}

.card.wide{grid-column:1/-1;border-color:var(--ok)}
.code{font-size:clamp(2.2rem,11vw,3.6rem);font-weight:900;letter-spacing:6px;color:var(--accent);text-align:center}
.names{display:flex;flex-wrap:wrap;gap:8px;margin-top:12px;justify-content:center}
.names span{background:var(--panel2);border:1px solid var(--line);border-radius:999px;padding:6px 12px}
tr.me td{background:rgba(255,204,51,.15)}
.error{color:#ff9da0;font-weight:700;margin-top:10px;min-height:1.5em}

.arcade{display:flex;justify-content:center;gap:12px}
.lane-game{flex:1;max-width:300px;text-align:center;min-width:0}
.lane-game canvas{display:block;width:100%;height:auto;max-height:58vh;object-fit:contain;touch-action:none;border-radius:8px}
.pad{display:grid;grid-template-columns:repeat(3,1fr);gap:6px;margin-top:8px;touch-action:none;user-select:none;-webkit-user-select:none;-webkit-touch-callout:none}
.pad button{background:#ebeb22;color:#c00;border:0;border-radius:12px;padding:10px 0;font-size:1.3rem;touch-action:none}
.pad [data-dir=up]{grid-column:2}
.pad [data-dir=left]{grid-column:1}

footer{text-align:center;color:var(--muted);font-size:.85rem;padding:28px 10px 20px}
footer a{color:var(--accent)}

@media (max-width:600px){
  .cards{grid-template-columns:1fr}
  .options{grid-template-columns:1fr}
  .opt{min-height:48px;padding:9px 12px}
  .lane{height:50px}
  .car{width:56px}
  .flame{width:24px;height:12px}
  .hero{padding-top:16px}
}
@media (prefers-reduced-motion:reduce){
  *,*::before,*::after{animation:none !important;transition:none !important}
  .confetti{display:none}
}
</style>
<link rel="stylesheet" href="assets/theme.css">
</head>
<body>
<div class="wrap">
  <?php include __DIR__ . '/includes/header.php'; ?>

  <noscript><p class="panel">Please turn on JavaScript to play MindBot Turbo Race.</p></noscript>

  <div class="gamebar" id="gamebar" hidden>
    <button class="icon-btn" type="button" id="gbHome">← Back to Home</button>
    <button class="icon-btn" type="button" id="gbRestart">Restart Game</button>
    <button class="icon-btn" type="button" id="gbPause">⏸ Pause</button>
    <button class="icon-btn" type="button" id="gbFull">Fullscreen</button>
    <button class="icon-btn" type="button" id="gbExit">Exit Fullscreen</button>
    <span id="gbStatus"></span>
  </div>
  <div class="pausebox" id="pausebox" hidden><div>⏸ <span>Paused</span></div><button class="btn primary" type="button" id="resumeBtn">▶ Resume</button></div>
  <main>
    <!-- HOME -->
    <section id="home">
      <div class="hero">
        <h1>MindBot Turbo Race</h1>
        <p>Play, Learn &amp; Race — Class 6 to 10 Educational Car Racing</p>
        <div class="road-strip" id="heroRoad" aria-hidden="true"></div>
      </div>
      <div class="cards">
        <button class="card" type="button" data-action="solo"><span class="emoji">🤖</span><strong>Single Player</strong><small>Solo vs Auto Bot — Easy, Medium or Pro</small></button>
        <button class="card" type="button" data-action="multi"><span class="emoji">👫</span><strong>Multiplayer</strong><small>2 to 4 friends on the same screen</small></button>
        <button class="card wide" type="button" data-action="online"><span class="emoji">🌐</span><strong>Online Race — own phones</strong><small>धेरै विद्यार्थी एकैपटक: create a room, share the code, up to 40 racers</small></button>
        <button class="card" type="button" data-action="car1"><span class="emoji">🕹️</span><strong>Car Master — Single</strong><small>Dodge the traffic. No questions, just drive!</small></button>
        <button class="card" type="button" data-action="car2"><span class="emoji">🎮</span><strong>Car Master — Dual</strong><small>2 players, side by side on one screen</small></button>
        <button class="card" type="button" data-action="help"><span class="emoji">📘</span><strong>How to Play</strong><small>खेल्ने तरिका — rules, scoring, controls</small></button>
        <button class="card" type="button" data-action="dashboard"><span class="emoji">🏆</span><strong>Dashboard &amp; Leaderboard</strong><small>Top racers, wins, accuracy, history</small></button>
      </div>
    </section>

    <!-- SETUP -->
    <section id="setup" class="panel" hidden>
      <h2 id="setupTitle">Race setup</h2>
      <div class="field-title">Class / कक्षा</div>
      <div class="chips" id="classChips"></div>
      <label class="field" for="subjectSel">Subject / विषय</label>
      <select id="subjectSel"></select>
      <div id="countWrap">
        <div class="field-title">Number of players</div>
        <div class="chips" id="countChips"></div>
      </div>
      <div id="diffWrap">
        <div class="field-title">Bot difficulty</div>
        <div class="chips" id="diffChips"></div>
      </div>
      <div class="field-title">Racer names</div>
      <div id="playerRows"></div>
      <div class="actions">
        <button class="btn" type="button" data-action="home">← Back</button>
        <button class="btn primary" type="button" id="startBtn">🚦 Start Race</button>
      </div>
    </section>

    <!-- RACE -->
    <section id="race" hidden>
      <div class="race-bar">
        <span id="raceInfo"></span>
        <button class="icon-btn" type="button" id="quitBtn">✖ Quit</button>
      </div>
      <div class="track" id="track"></div>
      <div class="panel qbox">
        <div id="readyView" class="ready" hidden></div>
        <div id="quizView">
          <div class="qmeta"><span class="turn" id="turnLabel"></span><span id="qTag"></span><span id="timeLeft"></span></div>
          <div class="timer"><i id="timerFill"></i></div>
          <div class="question" id="qText"></div>
          <div class="question-np" id="qTextNp" lang="ne"></div>
          <div class="options" id="options"></div>
          <div class="feedback" id="feedback" role="status" aria-live="polite"></div>
        </div>
      </div>
    </section>

    <!-- CAR MASTER (arcade) -->
    <section id="arcade" hidden>
      <div class="race-bar"><span>🕹️ Car Master</span><button class="icon-btn" type="button" data-action="home">✖ Exit</button></div>
      <div class="arcade" id="arcadeArea"></div>
      <div class="panel" id="arcadeOver" hidden>
        <h2 id="arcadeTitle" style="text-align:center"></h2>
        <div id="arcadeNames" style="margin-top:10px"></div>
        <div class="actions">
          <button class="btn primary" type="button" id="arcadeAgain">🔁 Restart (Enter)</button>
          <button class="btn" type="button" data-action="dashboard">🏆 Save &amp; Dashboard</button>
        </div>
      </div>
      <p class="muted" style="text-align:center;margin-top:10px" id="arcadeHint"></p>
    </section>

    <!-- ONLINE -->
    <section id="online" hidden>
      <div class="panel" id="onJoin">
        <h2>🌐 Online Race</h2>
        <p class="muted">Each student uses their own phone or computer. Use your first name or a nickname — it appears on the public dashboard.</p>
        <label class="field" for="onName">Your name / तपाईंको नाम</label>
        <input type="text" id="onName" maxlength="14" autocomplete="off">
        <label class="field" for="onCode">Room code (to join a friend or teacher)</label>
        <input type="text" id="onCode" maxlength="6" inputmode="numeric" autocomplete="off" placeholder="6 digits">
        <div class="actions"><button class="btn primary" type="button" id="onJoinBtn">➡️ Join Room</button></div>
        <h2 style="margin-top:22px">Or create a new room</h2>
        <div class="field-title">Class / कक्षा</div>
        <div class="chips" id="onClassChips"></div>
        <label class="field" for="onSubject">Subject / विषय</label>
        <select id="onSubject"></select>
        <div class="actions">
          <button class="btn" type="button" data-action="home">← Back</button>
          <button class="btn primary" type="button" id="onCreateBtn">➕ Create Room</button>
        </div>
        <div class="error" id="onError" role="alert"></div>
      </div>

      <div class="panel" id="onLobby" hidden>
        <p style="text-align:center">Room code / कोठा नम्बर</p>
        <div class="code" id="lobbyCode"></div>
        <p class="muted" id="lobbyInfo" style="text-align:center"></p>
        <div class="names" id="lobbyNames"></div>
        <div class="actions">
          <button class="btn" type="button" data-action="onLeave">✖ Leave</button>
          <button class="btn" type="button" id="onCopyBtn">🔗 Copy invite link</button>
          <button class="btn primary" type="button" id="onStartBtn">🚦 Start for everyone</button>
        </div>
      </div>

      <div id="onRace" hidden>
        <div class="race-bar"><span id="onInfo"></span>
          <span><button class="icon-btn" type="button" id="onEndBtn">🏁 End for all</button>
          <button class="icon-btn" type="button" data-action="onLeave">✖ Quit</button></span></div>
        <div class="track" id="onTrack"></div>
        <div class="panel">
          <div id="onQuiz">
            <div class="qmeta"><span class="turn" id="onTurn"></span><span id="onTag"></span><span id="onTime"></span></div>
            <div class="timer"><i id="onFill"></i></div>
            <div class="question" id="onQ"></div>
            <div class="question-np" id="onQNp" lang="ne"></div>
            <div class="options" id="onOptions"></div>
          </div>
          <div class="feedback" id="onFeedback" role="status" aria-live="polite"></div>
        </div>
      </div>

      <div class="panel" id="onBoard" hidden>
        <h2 id="onBoardTitle" style="text-align:center"></h2>
        <div class="table-wrap"><table id="onTable"></table></div>
        <div class="actions">
          <button class="btn primary" type="button" data-action="online">🌐 New online race</button>
          <button class="btn" type="button" data-action="dashboard">🏆 Dashboard</button>
          <button class="btn" type="button" data-action="home">🏠 Home</button>
        </div>
      </div>
    </section>

    <!-- RESULTS -->
    <section id="results" hidden>
      <div class="panel">
        <h2 id="resultTitle" style="text-align:center"></h2>
        <p id="resultSub" class="muted" style="text-align:center"></p>
        <div class="podium" id="podium"></div>
        <div class="table-wrap"><table id="resultTable"></table></div>
        <div id="review"></div>
        <div class="actions">
          <button class="btn primary" type="button" id="againBtn">🔁 Race Again</button>
          <button class="btn" type="button" data-action="dashboard">🏆 Dashboard</button>
          <button class="btn" type="button" data-action="home">🏠 Home</button>
        </div>
      </div>
    </section>
  </main>

  <?php include __DIR__ . '/includes/footer.php'; ?>
</div>

<div class="countdown" id="countdown" hidden aria-live="assertive"></div>

<!-- TUTORIAL -->
<div class="overlay" id="helpModal" hidden>
  <div class="modal" role="dialog" aria-modal="true" aria-labelledby="helpTitle">
    <div class="modal-head"><h2 id="helpTitle">How to Play / खेल्ने तरिका</h2><button class="icon-btn" type="button" data-close>✖</button></div>
    <h3>Rules</h3>
    <ul>
      <li>Choose your class and subject, then answer questions to drive your car to the chequered finish line.</li>
      <li><strong>Solo:</strong> keep answering while the Auto Bot drives. Reach the finish before it does.</li>
      <li><strong>Friends:</strong> take turns on one device. Everyone gets the same number of turns. If two finish in the same round, the higher total score wins, then the faster time.</li>
      <li>The race stops after 15 questions each if nobody has finished.</li>
      <li><strong>Online:</strong> one person creates a room and shares the code. Everyone gets the same questions on their own phone. The first to reach 100% wins.</li>
    </ul>
    <h3>Scoring</h3>
    <ul>
      <li>Correct answer: <strong>+20%</strong></li>
      <li>Speed bonus: <strong>+5%</strong> within 7 seconds, <strong>+2%</strong> within 12 seconds</li>
      <li>Wrong answer or time up (25 s): <strong>−5%</strong></li>
    </ul>
    <h3>Car Master</h3>
    <ul>
      <li>Avoid the other cars. Your score grows while you survive, and traffic gets faster.</li>
      <li>Single: arrow keys or touch buttons. Dual: Player 1 uses <strong>W A S D</strong>, Player 2 uses the <strong>arrow keys</strong>, or each uses their own touch buttons.</li>
      <li lang="ne">अरू गाडीसँग नठोक्कीकन धेरै बेर चलाउनुहोस्।</li>
    </ul>
    <h3>Controls</h3>
    <ul>
      <li>Tap or click an answer. Keyboard: <strong>1–4</strong> or <strong>A–D</strong>; <strong>Enter</strong> when you are ready for your turn.</li>
    </ul>
    <div lang="ne">
      <h3>नियमहरू</h3>
      <ul>
        <li>कक्षा र विषय छान्नुहोस्, अनि प्रश्नको उत्तर दिएर आफ्नो कार अन्तिम रेखासम्म पुर्‍याउनुहोस्।</li>
        <li><strong>एक्लै:</strong> अटो बोटभन्दा पहिले अन्तिम रेखामा पुग्नुहोस्।</li>
        <li><strong>साथीहरूसँग:</strong> एउटै मोबाइल वा कम्प्युटरमा पालैपालो खेल्नुहोस्। सबैले बराबर पालो पाउँछन्।</li>
        <li><strong>अनलाइन:</strong> एक जनाले कोठा बनाएर कोड दिनुहोस्। सबैले आफ्नै मोबाइलबाट उही प्रश्न खेल्छन्। पहिले पुग्नेले जित्छ।</li>
        <li>कोही पनि नपुगे प्रत्येकले १५ प्रश्न खेलेपछि दौड सकिन्छ।</li>
      </ul>
      <h3>अंक</h3>
      <ul>
        <li>सही उत्तर: <strong>+२०%</strong></li>
        <li>छिटो उत्तर: ७ सेकेन्डभित्र <strong>+५%</strong>, १२ सेकेन्डभित्र <strong>+२%</strong></li>
        <li>गलत उत्तर वा समय सकिएमा (२५ सेकेन्ड): <strong>−५%</strong></li>
      </ul>
      <h3>नियन्त्रण</h3>
      <ul><li>उत्तरमा थिच्नुहोस्। किबोर्डमा <strong>1–4</strong> वा <strong>A–D</strong>, पालो सुरु गर्न <strong>Enter</strong>।</li></ul>
    </div>
  </div>
</div>

<!-- DASHBOARD -->
<div class="overlay" id="dashModal" hidden>
  <div class="modal" role="dialog" aria-modal="true" aria-labelledby="dashTitle">
    <div class="modal-head"><h2 id="dashTitle">🏆 Student Dashboard</h2><button class="icon-btn" type="button" data-close>✖</button></div>
    <h3>👤 My profile</h3>
    <label class="field" for="nick">Nickname</label>
    <input type="text" id="nick" maxlength="14" autocomplete="off">
    <div id="profile"></div>
    <h3>🏆 Live leaderboard</h3>
    <div id="netBoard"></div>
    <h3>🕹️ Car Master — top scores</h3>
    <div id="carBoard"></div>
    <h3>📱 This device (solo and same-screen races)</h3>
    <p class="muted">Saved in this browser only.</p>
    <div id="dashBody"></div>
    <div class="actions"><button class="btn danger" type="button" id="clearBtn">🗑 Clear Records</button></div>
  </div>
</div>

<!-- CONFIRM -->
<div class="overlay" id="confirmModal" hidden style="z-index:50">
  <div class="modal small" role="alertdialog" aria-modal="true" aria-labelledby="confirmText">
    <p id="confirmText"></p>
    <div class="actions">
      <button class="btn" type="button" id="confirmNo">Cancel</button>
      <button class="btn danger" type="button" id="confirmYes">Yes</button>
    </div>
  </div>
</div>

<script>
(function(){
"use strict";

/* ========== QUESTION BANK ==========
   Format: [English, Nepali, correct, wrong, wrong, wrong]  (options are shuffled at run time) */
const BANK = {
  "67": {
    math: [
      ["What is 3/4 + 1/8?","३/४ + १/८ कति हुन्छ?","7/8","4/12","1/2","5/8"],
      ["What is the LCM of 4 and 6?","४ र ६ को ल.स. कति हो?","12","24","2","10"],
      ["What is the HCF of 18 and 24?","१८ र २४ को म.स. कति हो?","6","3","12","72"],
      ["What is 25% of 200?","२०० को २५% कति हुन्छ?","50","25","75","40"],
      ["The angles of a triangle add up to?","त्रिभुजका कोणहरूको योगफल कति हुन्छ?","180°","90°","270°","360°"],
      ["Solve: x + 7 = 15","हल गर्नुहोस्: x + ७ = १५","x = 8","x = 22","x = 7","x = 9"],
      ["Perimeter of a square with side 9 cm?","९ से.मी. भुजा भएको वर्गको परिमिति?","36 cm","81 cm","18 cm","27 cm"],
      ["What is (−8) + 5?","(−८) + ५ कति हुन्छ?","−3","3","−13","13"],
      ["Which of these is a prime number?","यीमध्ये रूढ संख्या कुन हो?","29","21","27","33"]
    ],
    science: [
      ["Which gas do plants take in for photosynthesis?","प्रकाश संश्लेषणमा बिरुवाले कुन ग्यास लिन्छन्?","Carbon dioxide","Oxygen","Nitrogen","Hydrogen"],
      ["What is the SI unit of force?","बलको SI एकाइ के हो?","Newton","Joule","Watt","Pascal"],
      ["Which is the closest planet to the Sun?","सूर्यको सबैभन्दा नजिकको ग्रह कुन हो?","Mercury (बुध)","Venus (शुक्र)","Earth (पृथ्वी)","Mars (मंगल)"],
      ["At normal pressure, pure water boils at?","सामान्य चापमा शुद्ध पानी कति तापक्रममा उम्लन्छ?","100 °C","0 °C","50 °C","212 °C"],
      ["Which organ pumps blood in our body?","शरीरमा रगत पम्प गर्ने अंग कुन हो?","Heart (मुटु)","Lungs (फोक्सो)","Liver (कलेजो)","Kidney (मिर्गौला)"],
      ["The basic unit of life is the?","जीवनको आधारभूत एकाइ के हो?","Cell (कोष)","Tissue (तन्तु)","Organ (अंग)","Atom (परमाणु)"],
      ["Changing liquid into vapour is called?","तरल पदार्थ वाफमा बदलिने प्रक्रियालाई के भनिन्छ?","Evaporation","Condensation","Freezing","Melting"],
      ["The chemical formula of water is?","पानीको रासायनिक सूत्र के हो?","H₂O","CO₂","O₂","NaCl"],
      ["Which of these is a renewable energy source?","यीमध्ये नवीकरणीय ऊर्जाको स्रोत कुन हो?","Solar energy","Coal","Petrol","Natural gas"]
    ],
    computer: [
      ["CPU stands for?","CPU को पूरा रूप के हो?","Central Processing Unit","Computer Personal Unit","Central Program Utility","Control Power Unit"],
      ["Which is an input device?","इनपुट उपकरण कुन हो?","Keyboard","Monitor","Printer","Speaker"],
      ["Which is an output device?","आउटपुट उपकरण कुन हो?","Monitor","Mouse","Scanner","Microphone"],
      ["How many bits make 1 byte?","१ बाइटमा कति बिट हुन्छन्?","8","4","16","1024"],
      ["RAM is which kind of memory?","RAM कस्तो प्रकारको मेमोरी हो?","Volatile (temporary)","Permanent","Optical","Magnetic tape"],
      ["Which of these is an operating system?","यीमध्ये अपरेटिङ सिस्टम कुन हो?","Linux","MS Word","Google Chrome","Paint"],
      ["The shortcut to copy in Windows is?","Windows मा कपी गर्ने सर्टकट कुन हो?","Ctrl + C","Ctrl + V","Ctrl + X","Ctrl + Z"],
      ["The brain of the computer is the?","कम्प्युटरको मस्तिष्क कसलाई भनिन्छ?","CPU","Hard disk","Monitor","Keyboard"]
    ],
    gk: [
      ["What is the capital city of Nepal?","नेपालको राजधानी कुन हो?","Kathmandu","Pokhara","Biratnagar","Bharatpur"],
      ["What is the national bird of Nepal?","नेपालको राष्ट्रिय पन्छी कुन हो?","Danphe (डाँफे)","Kalij (कालिज)","Peacock (मयूर)","Sparrow (भँगेरा)"],
      ["What is the national flower of Nepal?","नेपालको राष्ट्रिय फूल कुन हो?","Rhododendron (लालीगुराँस)","Lotus (कमल)","Marigold (सयपत्री)","Rose (गुलाब)"],
      ["How many provinces does Nepal have?","नेपालमा कति वटा प्रदेश छन्?","7","5","14","77"],
      ["The highest mountain in the world is?","विश्वको सबैभन्दा अग्लो हिमाल कुन हो?","Sagarmatha (सगरमाथा)","Kanchenjunga (कञ्चनजङ्घा)","Annapurna (अन्नपूर्ण)","Makalu (मकालु)"],
      ["Where was Gautam Buddha born?","गौतम बुद्धको जन्म कहाँ भएको थियो?","Lumbini","Janakpur","Gorkha","Bhaktapur"],
      ["How many districts does Nepal have?","नेपालमा कति जिल्ला छन्?","77","75","70","753"],
      ["What is the national animal of Nepal?","नेपालको राष्ट्रिय जनावर कुन हो?","Cow (गाई)","Tiger (बाघ)","Rhino (गैंडा)","Elephant (हात्ती)"]
    ]
  },
  "8": {
    math: [
      ["What is 2³ × 2²?","२³ × २² कति हुन्छ?","32","64","12","16"],
      ["Solve: 3x − 5 = 16","हल गर्नुहोस्: ३x − ५ = १६","x = 7","x = 11/3","x = 6","x = 9"],
      ["Simple interest on Rs 5000 at 10% per year for 2 years?","रु ५००० को वार्षिक १०% ले २ वर्षको साधारण ब्याज?","Rs 1000","Rs 500","Rs 1050","Rs 6000"],
      ["Area of a triangle with base 10 cm and height 6 cm?","आधार १० से.मी. र उचाइ ६ से.मी. भएको त्रिभुजको क्षेत्रफल?","30 cm²","60 cm²","16 cm²","36 cm²"],
      ["Factorise: x² − 9","खण्डीकरण गर्नुहोस्: x² − ९","(x−3)(x+3)","(x−3)²","(x+9)(x−1)","(x+3)²"],
      ["In a right triangle with legs 6 and 8, the hypotenuse is?","६ र ८ भुजा भएको समकोण त्रिभुजको कर्ण?","10","14","12","100"],
      ["The mean of 4, 8, 6, 10 and 12 is?","४, ८, ६, १० र १२ को औसत (मध्यक)?","8","6","10","40"],
      ["The binary number 1010 in decimal is?","बाइनरी १०१० को दशमलव मान?","10","8","12","5"],
      ["A Rs 800 item with 15% discount costs?","रु ८०० को सामानमा १५% छुट दिँदा मूल्य?","Rs 680","Rs 785","Rs 700","Rs 920"]
    ],
    science: [
      ["The powerhouse of the cell is the?","कोषको शक्ति गृह कसलाई भनिन्छ?","Mitochondria","Nucleus","Ribosome","Vacuole"],
      ["What is the chemical symbol of sodium?","सोडियमको रासायनिक सङ्केत के हो?","Na","So","S","Sd"],
      ["Speed is equal to?","गति (speed) बराबर के हुन्छ?","Distance ÷ Time","Time ÷ Distance","Distance × Time","Mass × Velocity"],
      ["The pH of a neutral solution at 25 °C is?","२५ °C मा उदासीन घोलको pH कति हुन्छ?","7","0","1","14"],
      ["Sound cannot travel through?","ध्वनि कुन माध्यमबाट जान सक्दैन?","Vacuum (शून्य)","Water","Steel","Air"],
      ["Which blood cells fight germs?","कुन रक्तकोषले रोगका किटाणुसँग लड्छन्?","White blood cells","Red blood cells","Platelets","Nerve cells"],
      ["The atomic number of an element equals its number of?","तत्वको परमाणु संख्या केको संख्या बराबर हुन्छ?","Protons","Neutrons","Protons + neutrons","Shells"],
      ["The SI unit of work and energy is?","कार्य र ऊर्जाको SI एकाइ के हो?","Joule","Newton","Watt","Ampere"],
      ["Which vitamin is made in our skin in sunlight?","घामको प्रकाशमा छालामा कुन भिटामिन बन्छ?","Vitamin D","Vitamin A","Vitamin C","Vitamin K"]
    ],
    computer: [
      ["HTML is mainly used to?","HTML मुख्यतः केका लागि प्रयोग हुन्छ?","Structure web pages","Edit photos","Manage hardware","Scan viruses"],
      ["1 KB (binary) equals?","१ KB (बाइनरी) बराबर कति हुन्छ?","1024 bytes","1000 bits","100 bytes","1024 MB"],
      ["LAN stands for?","LAN को पूरा रूप के हो?","Local Area Network","Large Access Node","Line Area Net","Local Access Number"],
      ["Which of these is a web browser?","यीमध्ये वेब ब्राउजर कुन हो?","Firefox","Windows","Excel","Python"],
      ["A harmful program that copies itself into other files is a?","अरू फाइलमा आफूलाई कपी गर्ने हानिकारक प्रोग्राम?","Virus","Compiler","Driver","Spreadsheet"],
      ["In a spreadsheet, a formula starts with?","स्प्रेडसिटमा सूत्र कुन चिन्हबाट सुरु हुन्छ?","=","#","@","&"],
      ["Which is the strongest password?","सबैभन्दा बलियो पासवर्ड कुन हो?","T9#mq!Lz72","12345678","password","ram2070"],
      ["WWW stands for?","WWW को पूरा रूप के हो?","World Wide Web","World Web Window","Wide World Wire","Web World Wide"]
    ],
    gk: [
      ["Which is the longest river of Nepal?","नेपालको सबैभन्दा लामो नदी कुन हो?","Karnali (कर्णाली)","Bagmati (बागमती)","Mechi (मेची)","Rapti (राप्ती)"],
      ["Which is the largest lake of Nepal?","नेपालको सबैभन्दा ठूलो ताल कुन हो?","Rara (रारा)","Phewa (फेवा)","Begnas (बेगनास)","Tilicho (तिलिचो)"],
      ["Who started the unification of modern Nepal?","आधुनिक नेपालको एकीकरण कसले सुरु गरे?","Prithvi Narayan Shah","Jung Bahadur Rana","Bhimsen Thapa","Amar Singh Thapa"],
      ["Nepal's first national park is?","नेपालको पहिलो राष्ट्रिय निकुञ्ज कुन हो?","Chitwan","Bardiya","Sagarmatha","Rara"],
      ["Nepal Standard Time is ahead of UTC by?","नेपाली समय UTC भन्दा कति अगाडि छ?","5 h 45 min","5 h 30 min","6 h","4 h 45 min"],
      ["The capital of Gandaki Province is?","गण्डकी प्रदेशको राजधानी कुन हो?","Pokhara","Butwal","Hetauda","Birendranagar"],
      ["The capital of Karnali Province is?","कर्णाली प्रदेशको राजधानी कुन हो?","Birendranagar","Jumla","Nepalgunj","Dhangadhi"],
      ["Where is the headquarters (Secretariat) of SAARC?","सार्कको सचिवालय कहाँ छ?","Kathmandu","New Delhi","Dhaka","Colombo"]
    ]
  },
  "910": {
    math: [
      ["The roots of x² − 5x + 6 = 0 are?","x² − ५x + ६ = ० का मूलहरू?","2 and 3","−2 and −3","1 and 6","−1 and 6"],
      ["The value of sin 30° + cos 60° is?","sin ३०° + cos ६०° को मान?","1","√3","1/2","0"],
      ["Compound interest on Rs 10,000 at 10% p.a. for 2 years (yearly)?","रु १०,००० को १०% ले २ वर्षको चक्रीय ब्याज (वार्षिक)?","Rs 2100","Rs 2000","Rs 1100","Rs 2200"],
      ["If n(A)=20, n(B)=15 and n(A∩B)=5, then n(A∪B) is?","n(A)=२०, n(B)=१५, n(A∩B)=५ भए n(A∪B)?","30","35","40","25"],
      ["The volume of a cylinder is?","बेलनाको आयतन कुन सूत्रले निकालिन्छ?","πr²h","2πrh","⅓πr²h","4⁄3 πr³"],
      ["What is a⁰ (a ≠ 0)?","a⁰ को मान कति हुन्छ (a ≠ ०)?","1","0","a","Undefined"],
      ["The slope of the line y = 4x − 7 is?","y = ४x − ७ रेखाको झुकाव (slope)?","4","−7","7","1/4"],
      ["A fair die is thrown once. P(even number)?","एउटा पासा एकपटक फ्याँक्दा जोर अंक आउने सम्भाव्यता?","1/2","1/6","1/3","2/3"],
      ["The value of tan 45° is?","tan ४५° को मान कति हो?","1","0","√3","1/√2"]
    ],
    science: [
      ["Newton's second law can be written as?","न्यूटनको दोस्रो नियम कसरी लेखिन्छ?","F = ma","E = mc²","V = IR","P = W/t"],
      ["Acceleration due to gravity on Earth is about?","पृथ्वीमा गुरुत्व प्रवेग लगभग कति हुन्छ?","9.8 m/s²","1.6 m/s²","98 m/s²","3 × 10⁸ m/s²"],
      ["Ohm's law states that?","ओमको नियम अनुसार?","V = IR","F = ma","P = F/A","W = F × d"],
      ["The power of a lens is measured in?","लेन्सको पावर कुन एकाइमा नापिन्छ?","Dioptre","Metre","Watt","Lumen"],
      ["DNA is mainly found in the?","DNA मुख्यतः कहाँ पाइन्छ?","Nucleus","Cell wall","Cell membrane","Ribosome"],
      ["Which of these is a noble gas?","यीमध्ये अक्रिय (noble) ग्यास कुन हो?","Argon","Oxygen","Chlorine","Nitrogen"],
      ["The valency of carbon is usually?","कार्बनको संयोजकता सामान्यतया कति हुन्छ?","4","2","1","6"],
      ["Which hormone lowers blood sugar?","रगतमा चिनीको मात्रा घटाउने हर्मोन कुन हो?","Insulin","Adrenaline","Thyroxine","Glucagon"],
      ["The main gas responsible for the human-caused greenhouse effect is?","मानव-सिर्जित हरितगृह प्रभावको मुख्य ग्यास कुन हो?","Carbon dioxide","Oxygen","Argon","Helium"]
    ],
    computer: [
      ["DBMS stands for?","DBMS को पूरा रूप के हो?","Database Management System","Data Backup Memory System","Digital Base Main Server","Database Making Software"],
      ["A primary key in a table must be?","तालिकाको प्राइमरी की कस्तो हुनुपर्छ?","Unique and not null","Always a name","Repeated","Empty"],
      ["In QBASIC, which statement shows output?","QBASIC मा आउटपुट देखाउन कुन स्टेटमेन्ट प्रयोग हुन्छ?","PRINT","INPUT","REM","DIM"],
      ["Which language is a low-level language?","यीमध्ये निम्न स्तरको (low-level) भाषा कुन हो?","Assembly language","Python","QBASIC","C#"],
      ["HTTP stands for?","HTTP को पूरा रूप के हो?","HyperText Transfer Protocol","High Transfer Text Process","HyperText Tool Program","Home Text Transfer Path"],
      ["In C, every statement usually ends with?","C भाषामा स्टेटमेन्ट प्रायः कुन चिन्हले अन्त्य हुन्छ?",";",":",".",","],
      ["In a star topology, all computers connect to a central?","स्टार टोपोलोजीमा सबै कम्प्युटर केन्द्रको केसँग जोडिन्छन्?","Hub or switch","Printer","Scanner","Keyboard"],
      ["An illegal or unwanted email sent in bulk is called?","थोकमा पठाइने अनावश्यक इमेललाई के भनिन्छ?","Spam","Cookie","Cache","Firewall"]
    ],
    gk: [
      ["In which year (AD) was the current Constitution of Nepal promulgated?","नेपालको वर्तमान संविधान कुन साल (ई.सं.) मा जारी भयो?","2015","2006","2008","2017"],
      ["How many members are in the House of Representatives?","प्रतिनिधि सभामा कति सदस्य हुन्छन्?","275","59","601","330"],
      ["How many members are in the National Assembly?","राष्ट्रिय सभामा कति सदस्य हुन्छन्?","59","275","56","110"],
      ["How many local levels are there in Nepal?","नेपालमा कति स्थानीय तह छन्?","753","744","293","460"],
      ["The central bank of Nepal is?","नेपालको केन्द्रीय बैंक कुन हो?","Nepal Rastra Bank","Nepal Bank Limited","Rastriya Banijya Bank","Agriculture Development Bank"],
      ["Nepal became a member of the United Nations in?","नेपाल संयुक्त राष्ट्रसंघको सदस्य कहिले बन्यो?","1955","1945","1965","1972"],
      ["The Sugauli Treaty was ratified in which year (AD)?","सुगौली सन्धि कुन साल (ई.सं.) मा अनुमोदन भयो?","1816","1846","1768","1950"],
      ["The first Nepali woman to climb Sagarmatha was?","सगरमाथा चढ्ने पहिलो नेपाली महिला को हुन्?","Pasang Lhamu Sherpa","Junko Tabei","Anuradha Koirala","Parijat"]
    ]
  }
};

/* ========== SETTINGS ========== */
const CLASSES = {"67":"Class 6–7 (Basic)","8":"Class 8 (BLE Level)","910":"Class 9–10 (SEE Level)"};
const SUBJECTS = {all:"All Subjects",math:"Mathematics",science:"Science",computer:"Computer Science",gk:"Nepal GK"};
const LEVELS = {easy:{label:"Easy",secs:105},medium:{label:"Medium",secs:70},pro:{label:"Pro",secs:46}}; // bot's time to finish
const CARS = [
  {color:"#ff4d5a",icon:"🦊"},{color:"#2f9bff",icon:"🐼"},
  {color:"#35d07f",icon:"🐯"},{color:"#c066ff",icon:"🦅"}
];
const BOT = {color:"#9aa4b5",icon:"🤖"};
const Q_TIME = 25, MAX_ROUNDS = 15, STORE_KEY = "mindbotTurboRace.v1", MUTE_KEY = "mindbotTurboRace.muted";

/* ========== HELPERS ========== */
const $ = id => document.getElementById(id);
function el(tag, props, ...kids){
  const n = document.createElement(tag);
  Object.assign(n, props || {});
  kids.forEach(k => { if(k !== null && k !== undefined) n.append(k); });
  return n;
}
function shuffle(a){
  for(let i=a.length-1;i>0;i--){const j=Math.floor(Math.random()*(i+1));[a[i],a[j]]=[a[j],a[i]];}
  return a;
}
// Car artwork: built only from our own constants (never from user input)
function carSVG(color){
  return '<svg viewBox="0 0 100 46" aria-hidden="true">'+
    '<path d="M4 34V24q0-5 7-6l15-2 12-11q3-3 8-3h18q5 0 9 4l10 11 10 3q5 2 5 7v7q0 3-4 3H8q-4 0-4-3z" fill="'+color+'"/>'+
    '<path d="M32 17l9-9q1-1 3-1h9v10zM58 7h6q3 0 5 2l8 8H58z" fill="#cdeaff"/>'+
    '<rect x="91" y="23" width="6" height="5" rx="2" fill="#fff6a8"/>'+
    '<g fill="#111" stroke="#ddd" stroke-width="3"><circle cx="26" cy="36" r="8"/><circle cx="76" cy="36" r="8"/></g></svg>';
}
const readStore = (key, fallback) => { try{ const v = JSON.parse(localStorage.getItem(key)); return v ?? fallback; }catch(e){ return fallback; } };
const writeStore = (key, val) => { try{ localStorage.setItem(key, JSON.stringify(val)); return true; }catch(e){ return false; } };
const loadMatches = () => { const d = readStore(STORE_KEY, []); return Array.isArray(d) ? d.filter(m => m && Array.isArray(m.players)) : []; };

/* ========== SOUND (Web Audio API) ========== */
const Sound = (() => {
  let ctx = null, muted = readStore(MUTE_KEY, false) === true;
  function ac(){
    if(muted) return null;
    try{
      if(!ctx) ctx = new (window.AudioContext || window.webkitAudioContext)();
      if(ctx.state === "suspended") ctx.resume();
    }catch(e){ return null; }
    return ctx;
  }
  function tone(freq, start, dur, type="sine", vol=.15, endFreq){
    const c = ac(); if(!c) return;
    const t = c.currentTime + start, o = c.createOscillator(), g = c.createGain();
    o.type = type; o.frequency.setValueAtTime(freq, t);
    if(endFreq) o.frequency.exponentialRampToValueAtTime(endFreq, t + dur);
    g.gain.setValueAtTime(.0001, t);
    g.gain.exponentialRampToValueAtTime(vol, t + .02);
    g.gain.exponentialRampToValueAtTime(.0001, t + dur);
    o.connect(g); g.connect(c.destination);
    o.start(t); o.stop(t + dur + .05);
  }
  return {
    get muted(){ return muted; },
    toggle(){ muted = !muted; writeStore(MUTE_KEY, muted); if(muted && ctx) ctx.suspend(); else if(!muted) ac(); },
    unlock(){ ac(); },
    rev(){ tone(60,0,.45,"sawtooth",.12,240); tone(90,.05,.45,"square",.05,360); },
    good(){ tone(660,0,.12,"triangle",.2); tone(880,.1,.12,"triangle",.2); tone(1320,.2,.22,"triangle",.18); },
    bad(){ tone(180,0,.35,"sawtooth",.12,90); },
    beep(high){ tone(high?880:440,0,high?.4:.18,"square",.1); },
    fanfare(){ [523,659,784,1047].forEach((f,i)=>tone(f,i*.16,.2,"triangle",.2)); tone(784,.7,.15,"triangle",.2); tone(1047,.86,.6,"triangle",.22); }
  };
})();
function paintMute(){ $("muteBtn").textContent = Sound.muted ? "🔇 Sound Off" : "🔊 Sound On"; }

/* ========== SCREENS & MODALS ========== */
function show(id){
  ["home","setup","race","results","online","arcade"].forEach(s => $(s).hidden = s !== id);
  window.scrollTo(0,0);
}
let lastFocus = null;
function openModal(id){ lastFocus = document.activeElement; $(id).hidden = false; const b = $(id).querySelector("button"); if(b) b.focus(); }
function closeModal(id){ $(id).hidden = true; if(lastFocus && lastFocus.focus) lastFocus.focus(); }
let confirmCb = null;
function ask(text, onYes){
  $("confirmText").textContent = text; confirmCb = onYes;
  $("confirmModal").hidden = false; $("confirmNo").focus();
}
function closeConfirm(yes){
  $("confirmModal").hidden = true;
  const cb = confirmCb; confirmCb = null;
  if(yes && cb) cb();
}

/* ========== SETUP ========== */
const setup = {mode:"solo", cls:"67", subject:"all", diff:"easy", count:2, names:["","","",""]};

function chips(box, entries, current, onPick){
  box.replaceChildren(...entries.map(([value,label]) => {
    const b = el("button", {type:"button", className:"chip", textContent:label});
    b.setAttribute("aria-pressed", String(value === current));
    b.onclick = () => {
      [...box.children].forEach(c => c.setAttribute("aria-pressed", String(c === b)));
      onPick(value);
    };
    return b;
  }));
}
function renderPlayerRows(){
  const n = setup.mode === "solo" ? 1 : setup.count;
  $("playerRows").replaceChildren(...Array.from({length:n}, (_,i) => {
    const pic = el("span"); pic.innerHTML = carSVG(CARS[i].color);
    const input = el("input", {type:"text", maxLength:14, placeholder:"Player " + (i+1), value:setup.names[i], autocomplete:"off"});
    input.setAttribute("aria-label", "Name of player " + (i+1));
    input.oninput = () => setup.names[i] = input.value;
    return el("div", {className:"player-row"}, pic.firstChild, el("span", {textContent:CARS[i].icon}), input);
  }));
}
function openSetup(mode){
  setup.mode = mode;
  $("setupTitle").textContent = mode === "solo" ? "🤖 Solo vs Auto Bot" : "👫 Multiplayer Race";
  $("countWrap").hidden = mode === "solo";
  $("diffWrap").hidden = mode !== "solo";
  chips($("classChips"), Object.entries(CLASSES), setup.cls, v => setup.cls = v);
  chips($("diffChips"), Object.entries(LEVELS).map(([k,v]) => [k,v.label]), setup.diff, v => setup.diff = v);
  chips($("countChips"), [[2,"2 Players"],[3,"3 Players"],[4,"4 Players"]], setup.count, v => { setup.count = v; renderPlayerRows(); });
  renderPlayerRows();
  show("setup");
}

/* ========== RACE ENGINE ========== */
let race = null;

function buildDeck(cls, subject){
  const keys = subject === "all" ? Object.keys(BANK[cls]) : [subject];
  return shuffle(keys.flatMap(k => BANK[cls][k].map(q => ({sub:k, en:q[0], np:q[1], answer:q[2], options:q.slice(2)}))));
}
function nextQuestion(){
  if(!race.deck.length){
    race.deck = buildDeck(race.cls, race.subject);
    // don't repeat the question just asked (cards are drawn from the end)
    if(race.q && race.deck[race.deck.length-1].en === race.q.en) race.deck.unshift(race.deck.pop());
  }
  return race.deck.pop();
}
function makeRacer(name, car, isBot){
  return {name, color:car.color, icon:car.icon, isBot, pos:0, score:0, correct:0, total:0, time:0, finishTime:null};
}
function uniqueNames(list, reserved){
  const used = new Set(reserved);
  return list.map((raw,i) => {
    const base = raw.trim().replace(/\s+/g," ") || "Player " + (i+1);
    let name = base, n = 2;
    while(used.has(name.toLowerCase())) name = base + " " + n++;
    used.add(name.toLowerCase());
    return name;
  });
}

function startRace(){
  stopRace();
  Sound.unlock();
  const solo = setup.mode === "solo";
  const names = uniqueNames(setup.names.slice(0, solo ? 1 : setup.count), solo ? ["auto bot"] : []);
  const racers = names.map((n,i) => makeRacer(n, CARS[i], false));
  if(solo) racers.push(makeRacer("Auto Bot", BOT, true));
  race = {
    solo, cls:setup.cls, subject:setup.subject, diff:setup.diff, racers,
    deck:[], q:null, turn:0, round:1, elapsed:0, used:0,
    phase:"countdown",   // countdown | ready | question | feedback | done
    timers:[], raf:0, last:0, missed:[], ui:{}
  };
  race.deck = buildDeck(race.cls, race.subject);
  buildTrack();
  $("raceInfo").textContent = CLASSES[race.cls] + " • " + SUBJECTS[race.subject] + (solo ? " • " + LEVELS[race.diff].label + " bot" : "");
  clearQuiz();
  show("race");
  runCountdown();
}
function later(fn, ms){
  const r = race;
  r.timers.push(setTimeout(() => { if(race === r) fn(); }, ms));
}
function stopRace(){
  if(race){ race.timers.forEach(clearTimeout); cancelAnimationFrame(race.raf); race = null; }
  $("countdown").hidden = true;
}
function buildTrack(){
  $("track").replaceChildren(...race.racers.map(r => {
    const car = el("div", {className:"car" + (r.isBot ? " smooth" : "")});
    car.innerHTML = '<div class="flame"></div>' + carSVG(r.color);
    const label = el("span", {className:"lane-label"});
    const lane = el("div", {className:"lane"}, label, el("div", {className:"finish"}), car);
    r.ui = {car, label, lane};
    return lane;
  }));
  race.racers.forEach(drawRacer);
}
function drawRacer(r){
  const p = Math.min(r.pos, 100) / 100;
  // 0% = start line, 100% = nose of the car inside the chequered strip
  const carW = r.ui.car.offsetWidth || (window.innerWidth <= 600 ? 56 : 72);
  r.ui.car.style.left = "calc(6px + (100% - " + (carW + 16) + "px) * " + p.toFixed(4) + ")";
  r.ui.label.textContent = r.icon + " " + r.name + " — " + Math.floor(Math.min(r.pos,100)) + "%";
}
function runCountdown(){
  const box = $("countdown"), steps = ["3","2","1","GO!"];
  box.hidden = false;
  steps.forEach((s,i) => later(() => {
    box.replaceChildren(el("span", {textContent:s}));
    Sound.beep(i === 3);
  }, i * 700));
  later(() => {
    box.hidden = true;
    Sound.rev();
    race.last = performance.now();
    race.raf = requestAnimationFrame(loop);
    if(race.solo) askQuestion(); else showReady();
  }, steps.length * 700);
}
function loop(now){
  if(!race || race.phase === "done") return;
  // Clamp the step so a hidden tab or sleeping phone does not fast-forward the race
  const dt = Math.min(Math.max((now - race.last) / 1000, 0), .25);
  race.last = now;
  const paused = userPaused || !$("confirmModal").hidden;
  if(!paused && race.phase === "question"){
    race.used += dt;
    race.elapsed += dt;
    if(race.solo){
      const bot = race.racers[1];
      bot.pos = Math.min(100, bot.pos + dt * 100 / LEVELS[race.diff].secs);
      drawRacer(bot);
      if(bot.pos >= 100){
        bot.score = 100; bot.finishTime = race.elapsed;
        race.racers[0].time += race.used;
        finishRace();
        return;
      }
    }
    paintTimer();
    if(race.used >= Q_TIME) answer(null);
  }
  race.raf = requestAnimationFrame(loop);
}
function paintTimer(){
  const left = Math.max(0, Q_TIME - race.used);
  const fill = $("timerFill");
  fill.style.transform = "scaleX(" + (left / Q_TIME) + ")";
  fill.classList.toggle("low", left <= 7);
  $("timeLeft").textContent = "⏱ " + Math.ceil(left) + "s";
}
function clearQuiz(){
  $("readyView").hidden = true;
  $("quizView").hidden = false;
  ["turnLabel","qTag","timeLeft","qText","qTextNp","feedback"].forEach(i => $(i).textContent = "");
  $("options").replaceChildren();
  $("timerFill").style.transform = "scaleX(1)";
  $("timerFill").classList.remove("low");
}
function highlightLane(){
  race.racers.forEach((r,i) => r.ui.lane.classList.toggle("active", !race.solo && i === race.turn));
}
function showReady(){
  race.phase = "ready";
  highlightLane();
  const r = race.racers[race.turn];
  const pic = el("div"); pic.innerHTML = carSVG(r.color);
  const btn = el("button", {type:"button", className:"btn primary", textContent:"I'm ready ▶"});
  btn.onclick = () => { if(race && race.phase === "ready") askQuestion(); };
  $("readyView").replaceChildren(
    pic,
    el("h2", {textContent:r.icon + " " + r.name + ", your turn!"}),
    el("p", {textContent:"Round " + race.round + " of " + MAX_ROUNDS + " • पालो तपाईंको! Pass the device, then tap."}),
    btn
  );
  $("quizView").hidden = true;
  $("readyView").hidden = false;
  btn.focus({preventScroll:true});
}
function askQuestion(){
  const r = race.racers[race.turn];
  race.q = nextQuestion();
  race.used = 0;
  clearQuiz();
  highlightLane();
  $("turnLabel").textContent = r.icon + " " + r.name;
  $("qTag").textContent = SUBJECTS[race.q.sub] + (race.solo ? " • Q" + (r.total+1) : " • Round " + race.round);
  $("qText").textContent = race.q.en;
  $("qTextNp").textContent = race.q.np;
  const options = shuffle(race.q.options.slice());
  $("options").replaceChildren(...options.map((text,i) => {
    const b = el("button", {type:"button", className:"opt"}, el("b", {textContent:"ABCD"[i]}), el("span", {textContent:text}));
    b.dataset.value = text;
    b.onclick = () => answer(text);
    return b;
  }));
  race.phase = "question";
  paintTimer();
}
function answer(choice){
  if(!race || userPaused || race.phase !== "question" || !$("confirmModal").hidden) return;
  race.phase = "feedback";
  const r = race.racers[race.turn], used = Math.min(race.used, Q_TIME);
  const right = choice === race.q.answer;
  r.total++;
  r.time += used;
  [...$("options").children].forEach(b => {
    b.disabled = true;
    if(b.dataset.value === race.q.answer) b.classList.add("correct");
    else if(b.dataset.value === choice) b.classList.add("wrong");
  });
  const car = r.ui.car;
  car.classList.remove("boost","skid");
  void car.offsetWidth; // restart the animation
  let msg;
  if(right){
    const bonus = used <= 7 ? 5 : used <= 12 ? 2 : 0;
    r.correct++;
    r.score += 20 + bonus;
    r.pos = Math.min(100, r.score);
    car.classList.add("boost");
    Sound.good(); Sound.rev();
    msg = "✅ Correct! +" + (20+bonus) + "%" + (bonus ? " (speed bonus ⚡)" : "");
  }else{
    r.score = Math.max(0, r.score - 5);
    r.pos = Math.min(100, r.score);
    car.classList.add("skid");
    Sound.bad();
    race.missed.push({who:r.name, q:race.q.en, a:race.q.answer});
    msg = (choice === null ? "⏰ Time up!" : "❌ Wrong.") + " −5% • Answer: " + race.q.answer;
  }
  if(r.pos >= 100 && r.finishTime === null) r.finishTime = race.elapsed;
  drawRacer(r);
  $("feedback").textContent = msg;
  later(() => { car.classList.remove("boost","skid"); advance(); }, right ? 1400 : 2600);
}
function advance(){
  // wait while the quit dialog is open
  if(userPaused || !$("confirmModal").hidden){ later(advance, 300); return; }
  if(race.solo){
    const me = race.racers[0];
    if(me.pos >= 100 || me.total >= MAX_ROUNDS) finishRace(); else askQuestion();
    return;
  }
  race.turn++;
  if(race.turn >= race.racers.length){
    // end of a round: everyone has had the same number of turns
    if(race.racers.some(r => r.pos >= 100) || race.round >= MAX_ROUNDS){ finishRace(); return; }
    race.turn = 0;
    race.round++;
  }
  showReady();
}

/* ========== RESULTS ========== */
const accuracy = (c,t) => t ? Math.round(c * 100 / t) : 0;
const fmtTime = s => { s = Math.round(s); return s >= 60 ? Math.floor(s/60) + "m " + (s%60) + "s" : s + "s"; };
const ordinal = n => n + (n%100 > 10 && n%100 < 14 ? "th" : ["th","st","nd","rd"][n%10] || "th");

function rankRacers(list){
  // finished first, then higher score, then less thinking time
  return list.slice().sort((a,b) =>
    (b.pos >= 100) - (a.pos >= 100) ||
    (b.isBot || a.isBot ? b.pos - a.pos : b.score - a.score) ||
    a.time - b.time);
}
const isTie = (a,b) => a.pos === b.pos && a.score === b.score && Math.round(a.time*10) === Math.round(b.time*10);

function finishRace(){
  if(race.phase === "done") return;
  race.phase = "done";
  cancelAnimationFrame(race.raf);
  race.timers.forEach(clearTimeout);
  const ranked = rankRacers(race.racers);
  ranked.forEach((r,i) => r.rank = i && isTie(ranked[i-1], r) ? ranked[i-1].rank : i+1);

  const match = {
    date:Date.now(), mode:race.solo ? "solo" : "multi", cls:race.cls, subject:race.subject,
    diff:race.solo ? race.diff : null,
    players:ranked.map(r => ({
      name:r.name, bot:r.isBot, rank:r.rank, score:r.score, correct:r.correct, total:r.total,
      time:r.isBot ? r.finishTime : Math.round(r.time*10)/10, finished:r.pos >= 100
    }))
  };
  const all = loadMatches();
  all.unshift(match);
  const saved = writeStore(STORE_KEY, all.slice(0,100));
  ranked.filter(r => !r.isBot).forEach(r => logGame(r.name, race.solo ? "Solo race" : "Friends race", r.score,
    r.correct + "/" + r.total + " correct • rank " + r.rank, race.missed.filter(m => m.who === r.name)));
  renderResults(ranked, saved);
}

function renderResults(ranked, saved){
  const solo = race.solo, winner = ranked[0];
  const anyFinished = ranked.some(r => r.pos >= 100);
  let title;
  if(solo) title = winner.isBot ? "🤖 Auto Bot wins — try again!" : "🎉 You beat the bot, " + winner.name + "!";
  else if(ranked[1].rank === 1) title = "🤝 It's a tie!";
  else title = "🏆 " + winner.name + " wins the race!";
  $("resultTitle").textContent = title;
  $("resultSub").textContent = $("raceInfo").textContent +
    (anyFinished ? "" : " • Question limit reached, ranked by distance") +
    (saved ? "" : " • Could not save this result in your browser");

  // podium order on screen: 2nd, 1st, 3rd
  $("podium").replaceChildren(...[1,0,2].map(i => {
    const r = ranked[i], place = el("div", {className:"place p" + (i+1)});
    if(r){
      const pic = el("div"); pic.innerHTML = carSVG(r.color);
      place.append(pic,
        el("div", {className:"who", textContent:r.icon + " " + r.name}),
        el("div", {className:"muted", textContent:r.isBot ? "Computer" : r.correct + " correct • " + accuracy(r.correct,r.total) + "%"}),
        el("div", {className:"block", textContent:ordinal(r.rank)}));
    }else{
      place.append(el("div", {className:"muted", textContent:"—"}), el("div", {className:"block", textContent:ordinal(i+1)}));
    }
    return place;
  }));

  const row = (cells, tag) => el("tr", null, ...cells.map(c => el(tag, {textContent:c})));
  $("resultTable").replaceChildren(
    row(["Rank","Racer","Correct","Accuracy","Time","Distance"], "th"),
    ...ranked.map(r => row([
      ordinal(r.rank), r.name,
      r.isBot ? "—" : r.correct + "/" + r.total,
      r.isBot ? "—" : accuracy(r.correct,r.total) + "%",
      r.isBot ? (r.finishTime === null ? "—" : fmtTime(r.finishTime)) : fmtTime(r.time),
      Math.floor(Math.min(r.pos,100)) + "%"
    ], "td")));

  if(race.missed.length){
    $("review").replaceChildren(
      el("details", {style:"margin-top:14px"},
        el("summary", {textContent:"📖 Review missed questions (" + race.missed.length + ")"}),
        el("ul", {className:"history"}, ...race.missed.map(m =>
          el("li", {textContent:(solo ? "" : m.who + ": ") + m.q + " → " + m.a})))));
  }else $("review").replaceChildren();

  show("results");
  if(solo && winner.isBot) Sound.bad();
  else { Sound.fanfare(); confetti(); }
}
function confetti(){
  for(let i=0;i<60;i++){
    const c = el("i", {className:"confetti"});
    c.style.left = Math.random()*100 + "vw";
    c.style.background = ["#ffcc33","#ff5a5f","#2f9bff","#35d07f","#c066ff"][i%5];
    c.style.animationDuration = 2 + Math.random()*2 + "s";
    c.style.animationDelay = Math.random()*.8 + "s";
    document.body.append(c);
    setTimeout(() => c.remove(), 5000);
  }
}

/* ========== DASHBOARD ========== */
function renderDashboard(){
  const matches = loadMatches(), body = $("dashBody");
  $("clearBtn").hidden = !matches.length && !loadCar().length;
  if(!matches.length){
    body.replaceChildren(el("p", {style:"margin-top:14px", textContent:"No races yet. Finish a race and your record will appear here. 🏁"}));
    return;
  }
  const stats = new Map();
  matches.forEach(m => m.players.forEach(p => {
    if(p.bot) return;
    const key = String(p.name).toLowerCase();
    const s = stats.get(key) || {name:p.name, races:0, wins:0, correct:0, total:0, best:null, cls:new Set(), modes:new Set()};
    s.races++;
    if(p.rank === 1 && p.correct > 0) s.wins++; // no win for a race with no right answer
    s.correct += p.correct; s.total += p.total;
    if(p.finished && (s.best === null || p.time < s.best)) s.best = p.time;
    s.cls.add(shortClass(m.cls));
    s.modes.add(m.mode === "solo" ? "Solo" : "Friends");
    stats.set(key, s);
  }));
  const top = [...stats.values()].sort((a,b) =>
    b.wins - a.wins || b.correct - a.correct || accuracy(b.correct,b.total) - accuracy(a.correct,a.total)).slice(0,10);

  const row = (cells, tag) => el("tr", null, ...cells.map(c => el(tag, {textContent:c})));
  const table = el("table", null,
    row(["#","Racer","Wins","Races","Correct","Accuracy","Best time","Class","Mode"], "th"),
    ...top.map((s,i) => row([
      ["🥇","🥈","🥉"][i] || i+1, s.name, s.wins, s.races, s.correct, accuracy(s.correct,s.total) + "%",
      s.best === null ? "—" : fmtTime(s.best), [...s.cls].join(", "), [...s.modes].join(", ")
    ], "td")));

  const history = el("ul", {className:"history"}, ...matches.slice(0,20).map(m => {
    const mode = m.mode === "solo" ? "Solo (" + (LEVELS[m.diff]?.label || "") + ")" : "Friends";
    const who = m.players.map(p => p.rank + ". " + p.name + (p.bot ? "" : " (" + p.correct + "/" + p.total + ")")).join("  •  ");
    return el("li", null,
      el("div", {className:"muted", textContent:new Date(m.date).toLocaleString() + " • " + mode + " • Class " + shortClass(m.cls) + " • " + (SUBJECTS[m.subject] || "")}),
      el("div", {textContent:who}));
  }));

  body.replaceChildren(
    el("h3", {textContent:"Top Racers"}), el("div", {className:"table-wrap"}, table),
    el("h3", {textContent:"Match History (latest 20)"}), history);
}
function shortClass(c){ return c === "67" ? "6–7" : c === "910" ? "9–10" : "8"; }

/* ========== ONLINE ROOMS (needs api.php) ========== */
const SESSION = "mindbotTurboRace.room", ON_QUESTIONS = 15;
let net = null, onCls = "67";

async function api(data){
  let res, json;
  try{
    res = await fetch("api.php", {method:"POST", headers:{"Content-Type":"application/json"}, body:JSON.stringify(data), cache:"no-store", signal:AbortSignal.timeout ? AbortSignal.timeout(8000) : undefined});
    json = await res.json();
  }catch(e){ throw {offline:true, message:"Cannot reach the online server. Check your internet. (Teacher: api.php must be uploaded to the website.)"}; }
  if(!json.ok) throw {message:json.error || "Something went wrong."};
  return json;
}
const session = {
  get(){ try{ return JSON.parse(sessionStorage.getItem(SESSION)); }catch(e){ return null; } },
  set(v){ try{ v ? sessionStorage.setItem(SESSION, JSON.stringify(v)) : sessionStorage.removeItem(SESSION); }catch(e){} }
};
function onView(id){ ["onJoin","onLobby","onRace","onBoard"].forEach(v => $(v).hidden = v !== id); }
function openOnline(){
  chips($("onClassChips"), Object.entries(CLASSES), onCls, v => onCls = v);
  $("onError").textContent = "";
  onView("onJoin");
  show("online");
}
function stopNet(){
  if(net){ clearTimeout(net.poll); clearInterval(net.tick); clearTimeout(net.next); net = null; }
  $("countdown").hidden = true;
}
function leaveRoom(){
  if(net) api({action:"leave", ...net.auth}).catch(() => {});
  session.set(null);
  stopNet();
}
async function enterRoom(request){
  $("onError").textContent = "Connecting…";
  $("onJoinBtn").disabled = $("onCreateBtn").disabled = true;
  try{
    const state = await api(request);
    stopRace(); stopNet();
    const auth = {code:state.code, pid:state.pid, token:state.token};
    session.set(auth);
    connect(auth, state);
    $("onError").textContent = "";
  }catch(e){ $("onError").textContent = e.message; }
  $("onJoinBtn").disabled = $("onCreateBtn").disabled = false;
}
function connect(auth, state){
  net = {auth, state:null, me:null, started:false, asking:false, busy:false, again:false, poll:0, tick:0, next:0};
  apply(state);
  net.poll = setTimeout(sync, 1500);
}
// One request does both jobs: report my progress and fetch everyone else's
async function sync(){
  const n = net;
  if(!n) return;
  if(n.busy){ n.again = true; return; }
  clearTimeout(n.poll);
  n.busy = true;
  let delay = 2000;
  try{
    const m = n.me;
    const state = await api({action:"sync", ...n.auth, progress:m ? {score:m.score, correct:m.correct, total:m.total, time:m.time} : null});
    if(net !== n) return;
    apply(state);
  }catch(e){
    if(net !== n) return;
    if(!e.offline){ session.set(null); stopNet(); openOnline(); $("onError").textContent = e.message; return; }
    $("onFeedback").textContent = $("lobbyInfo").textContent = "📶 Connection lost. Reconnecting…";
    delay = 3000;
  }
  n.busy = false;
  if(n.state && n.state.status === "done") return;
  if(n.again){ n.again = false; delay = 100; }
  n.poll = setTimeout(sync, delay);
}
function apply(state){
  net.state = state;
  if(state.status === "lobby") return drawLobby();
  if(state.status === "done") return drawBoard();
  if(!net.started) return beginOnline();
  drawOnTrack();
}
function drawLobby(){
  const s = net.state, host = s.host === net.auth.pid;
  onView("onLobby");
  $("lobbyCode").textContent = s.code;
  $("lobbyInfo").textContent = CLASSES[s.cls] + " • " + SUBJECTS[s.subject] + " • " + s.players.length + " joined" + (host ? "" : " • Waiting for the host to start…");
  const sorted = s.players.slice().sort((a,b) => a.id - b.id);
  $("lobbyNames").replaceChildren(...sorted.map(p => el("span", {textContent:CARS[p.car].icon + " " + p.name + (p.id === s.host ? " (host)" : "") + (p.id === net.auth.pid ? " — you" : "")})));
  $("onStartBtn").hidden = !host;
}
function beginOnline(){
  const s = net.state, mine = s.players.find(p => p.id === net.auth.pid);
  net.started = true;
  // restored from the server, so a page refresh continues where the student left off
  net.me = {score:mine.score, correct:mine.correct, total:mine.total, time:mine.time};
  onView("onRace");
  $("onInfo").textContent = "Room " + s.code + " • " + CLASSES[s.cls] + " • " + SUBJECTS[s.subject];
  $("onEndBtn").hidden = s.host !== net.auth.pid;
  $("onFeedback").textContent = "";
  $("onQuiz").hidden = true;
  drawOnTrack();
  const n = net, go = performance.now() + Math.max(0, s.startIn) * 1000;
  let lastShown = "";
  const countdown = () => {
    if(net !== n || n.state.status !== "racing") return;
    const left = (go - performance.now()) / 1000;
    if(left > 0){
      const t = String(Math.ceil(left));
      if(t !== lastShown){ lastShown = t; $("countdown").replaceChildren(el("span", {textContent:t})); Sound.beep(false); }
      $("countdown").hidden = false;
      n.next = setTimeout(countdown, 100);
    }else{ $("countdown").hidden = true; Sound.rev(); onAsk(); }
  };
  countdown();
}
function drawOnTrack(){
  const s = net.state;
  // show the leaders, and always my own car
  let list = s.players.slice(0,6);
  if(!list.some(p => p.id === net.auth.pid)) list[5] = s.players.find(p => p.id === net.auth.pid);
  const track = $("onTrack"), have = new Map([...track.children].map(l => [l.dataset.id, l]));
  list.forEach((p,i) => {
    let lane = have.get(net.auth.code + p.id);
    if(!lane){
      const car = el("div", {className:"car"});
      car.innerHTML = '<div class="flame"></div>' + carSVG(CARS[p.car].color);
      lane = el("div", {className:"lane"}, el("span", {className:"lane-label"}), el("div", {className:"finish"}), car);
      lane.dataset.id = net.auth.code + p.id;
    }
    have.delete(net.auth.code + p.id);
    if(track.children[i] !== lane) track.insertBefore(lane, track.children[i] || null);
    const mine = p.id === net.auth.pid;
    const score = mine ? net.me.score : p.score;
    lane.classList.toggle("active", mine);
    lane.querySelector(".lane-label").textContent = "#" + p.rank + " " + CARS[p.car].icon + " " + p.name + " — " + Math.min(score,100) + "%" + (p.left ? " (left)" : "");
    const car = lane.querySelector(".car");
    car.style.left = "calc(6px + (100% - " + ((car.offsetWidth || 72) + 16) + "px) * " + Math.min(score,100)/100 + ")";
  });
  have.forEach(l => l.remove());
}
const onLimit = () => Math.min(ON_QUESTIONS, net.state.deck.length);
function onAsk(){
  const n = net, m = n.me;
  clearInterval(n.tick);
  if(m.score >= 100 || m.total >= onLimit()){
    $("onQuiz").hidden = true;
    $("onFeedback").textContent = (m.score >= 100 ? "🏁 You reached the finish!" : "✅ All questions done!") + " Waiting for the others…";
    return;
  }
  const [sub, i] = n.state.deck[m.total];
  const q = BANK[n.state.cls][sub][i];
  if(!q){ $("onFeedback").textContent = "Please refresh the page to get the latest questions."; return; }
  n.answerText = q[2];
  n.asking = true;
  n.began = performance.now();
  $("onQuiz").hidden = false;
  $("onFeedback").textContent = "";
  $("onTurn").textContent = "Q" + (m.total+1) + " of " + onLimit();
  $("onTag").textContent = SUBJECTS[sub];
  $("onQ").textContent = q[0];
  $("onQNp").textContent = q[1];
  $("onOptions").replaceChildren(...shuffle(q.slice(2)).map((text,k) => {
    const b = el("button", {type:"button", className:"opt"}, el("b", {textContent:"ABCD"[k]}), el("span", {textContent:text}));
    b.dataset.value = text;
    b.onclick = () => onAnswer(text);
    return b;
  }));
  const paint = () => {
    const left = Math.max(0, Q_TIME - (performance.now() - n.began) / 1000);
    $("onFill").style.transform = "scaleX(" + left / Q_TIME + ")";
    $("onFill").classList.toggle("low", left <= 7);
    $("onTime").textContent = "⏱ " + Math.ceil(left) + "s";
    if(left <= 0) onAnswer(null);
  };
  n.tick = setInterval(paint, 200);
  paint();
}
function onAnswer(choice){
  const n = net;
  if(!n || !n.asking || n.state.status !== "racing") return;
  n.asking = false;
  clearInterval(n.tick);
  const m = n.me, used = Math.min((performance.now() - n.began) / 1000, Q_TIME), right = choice === n.answerText;
  [...$("onOptions").children].forEach(b => {
    b.disabled = true;
    if(b.dataset.value === n.answerText) b.classList.add("correct");
    else if(b.dataset.value === choice) b.classList.add("wrong");
  });
  m.total++;
  m.time = Math.round((m.time + used) * 10) / 10;
  if(right){
    const bonus = used <= 7 ? 5 : used <= 12 ? 2 : 0;
    m.correct++; m.score += 20 + bonus;
    Sound.good();
    $("onFeedback").textContent = "✅ Correct! +" + (20+bonus) + "%";
  }else{
    m.score = Math.max(0, m.score - 5);
    Sound.bad();
    (n.missed = n.missed || []).push({q:$("onQ").textContent, a:n.answerText});
    $("onFeedback").textContent = (choice === null ? "⏰ Time up!" : "❌ Wrong.") + " −5% • Answer: " + n.answerText;
  }
  drawOnTrack();
  const car = $("onTrack").querySelector(".lane.active .car");
  if(car){ car.classList.add(right ? "boost" : "skid"); setTimeout(() => car.classList.remove("boost","skid"), 1200); }
  sync();
  n.next = setTimeout(() => { if(net === n && n.state.status === "racing") onAsk(); }, right ? 1200 : 2400);
}
const simpleRow = (cells, tag) => el("tr", null, ...cells.map(c => el(tag, {textContent:c})));
function drawBoard(){
  const s = net.state, me = net.auth.pid;
  clearInterval(net.tick); clearTimeout(net.next); clearTimeout(net.poll);
  net.asking = false;
  session.set(null);
  $("countdown").hidden = true;
  onView("onBoard");
  const mine = s.players.find(p => p.id === me);
  if(mine) logGame(mine.name, "Online race", mine.score, mine.correct + "/" + mine.total + " correct • rank " + mine.rank, net.missed || []);
  const first = s.players[0];
  $("onBoardTitle").textContent = first && first.correct ? "🏆 " + first.name + " wins!" : "🏁 Race over";
  $("onTable").replaceChildren(
    simpleRow(["Rank","Racer","Correct","Accuracy","Finish time","Distance"], "th"),
    ...s.players.map(p => {
      const tr = simpleRow([["🥇 1st","🥈 2nd","🥉 3rd"][p.rank-1] || ordinal(p.rank), p.name, p.correct + "/" + p.total,
        accuracy(p.correct,p.total) + "%", p.finish === null ? "—" : fmtTime(p.finish), Math.min(p.score,100) + "%"], "td");
      if(p.id === me) tr.className = "me";
      return tr;
    }));
  Sound.fanfare(); confetti();
}
async function renderNetBoard(){
  const box = $("netBoard");
  if(!box.firstChild) box.replaceChildren(el("p", {className:"muted", textContent:"Loading…"}));
  let data;
  try{ await pendingScores; data = await api({action:"leaderboard"}); }
  catch(e){ box.replaceChildren(el("p", {className:"muted", textContent:e.message})); return; }
  const stats = new Map();
  const add = (name, score) => {
    const k = String(name).toLowerCase(), x = stats.get(k) || {name, score:0, games:0};
    x.score += score || 0; x.games++; stats.set(k, x);
  };
  data.matches.forEach(m => m.players.forEach(p => add(p.name, p.score)));
  const all = [...stats.values()].sort((a,b) => b.score - a.score || a.games - b.games);
  const nick = $("nick").value.trim().toLowerCase();
  const rows = all.slice(0,20).map((x,i) => {
    const tr = simpleRow([["🥇","🥈","🥉"][i] || i+1, x.name, x.score, x.games], "td");
    tr.className = i < 3 ? "r" + (i+1) : "";
    return tr;
  });
  const at = all.findIndex(x => x.name.toLowerCase() === nick);
  box.replaceChildren(
    el("p", {textContent:at < 0 ? "Play an online race to get a rank." : "Your online rank: #" + (at+1)}),
    all.length ? el("div", {className:"table-wrap"}, el("table", null, simpleRow(["Rank","Nickname","Score","Games played"], "th"), ...rows))
               : el("p", {className:"muted", textContent:"No online races yet."}));
  const arcade = el("div", null, el("p", {className:"muted", textContent:"Car Master — all students"}), scoreTable(data.arcade || []));
  box.append(arcade);
}

$("onSubject").append(...Object.entries(SUBJECTS).map(([v,t]) => el("option", {value:v, textContent:t})));
$("onCreateBtn").onclick = () => {
  Sound.unlock();
  const subject = $("onSubject").value;
  const keys = subject === "all" ? Object.keys(BANK[onCls]) : [subject];
  let deck = shuffle(keys.flatMap(k => BANK[onCls][k].map((q,i) => [k,i])));
  // a single subject has fewer than 15 questions, so the race is as long as the list
  enterRoom({action:"create", name:$("onName").value, cls:onCls, subject, deck:deck.slice(0, ON_QUESTIONS)});
};
$("onJoinBtn").onclick = () => {
  Sound.unlock();
  const code = $("onCode").value.trim();
  if(!/^\d{6}$/.test(code)){ $("onError").textContent = "Enter the 6-digit room code."; return; }
  enterRoom({action:"join", code, name:$("onName").value});
};
$("onStartBtn").onclick = async () => {
  const n = net;
  try{ const state = await api({action:"start", ...n.auth}); if(net === n) apply(state); }
  catch(e){ $("lobbyInfo").textContent = e.message; }
};
$("onEndBtn").onclick = () => ask("End the race for everyone and show results?", async () => {
  const n = net; if(!n) return;
  try{ const state = await api({action:"end", ...n.auth}); if(net === n) apply(state); }
  catch(e){ $("onFeedback").textContent = e.message; }
});
$("onCopyBtn").onclick = async () => {
  const link = location.origin + location.pathname + "?room=" + net.auth.code;
  try{ await navigator.clipboard.writeText(link); $("onCopyBtn").textContent = "✅ Link copied"; }
  catch(e){ $("onCopyBtn").textContent = link; }
};

/* ========== CAR MASTER (classic arcade game) ========== */
const CAR_KEY = "mindbotTurboRace.car", CW = 300, CH = 600, CAR_W = 40, CAR_H = 60;
let game = null;
const KEYSETS = {
  one:{arrowleft:"left",arrowright:"right",arrowup:"up",arrowdown:"down",a:"left",d:"right",w:"up",s:"down"},
  p1:{a:"left",d:"right",w:"up",s:"down"},
  p2:{arrowleft:"left",arrowright:"right",arrowup:"up",arrowdown:"down"}
};
const loadCar = () => { const d = readStore(CAR_KEY, []); return Array.isArray(d) ? d.filter(x => x && typeof x.score === "number") : []; };

function newDriver(canvas){
  return {canvas, ctx:canvas.getContext("2d"), x:170, y:CH - CH*.08 - CAR_H, dead:false, score:0, ticks:0, speed:5, lineSpeed:2,
    held:{left:false,right:false,up:false,down:false}, lines:[-150,145,440,735],
    traffic:[{x:170,y:-100,c:"#e22"},{x:90,y:-250,c:"#24e"},{x:130,y:-420,c:"#1a8f2a"}]};
}
function startArcade(count){
  stopArcade();
  Sound.unlock();
  const names = readStore(CAR_KEY + ".names", []);
  const g = game = {count, drivers:[], names:[], raf:0, last:0, acc:0, wait:2.1, beep:4, over:false, saved:false};
  $("arcadeArea").replaceChildren(...Array.from({length:count}, (_,i) => {
    const canvas = el("canvas", {width:CW, height:CH});
    canvas.setAttribute("aria-label", "Road for player " + (i+1));
    const pad = el("div", {className:"pad"}, ...[["up","▲"],["left","◀"],["down","▼"],["right","▶"]].map(([dir,t]) => {
      const b = el("button", {type:"button", textContent:t});
      b.dataset.dir = dir;
      b.setAttribute("aria-label", "Player " + (i+1) + " " + dir);
      const set = on => e => { e.preventDefault(); if(game === g) g.drivers[i].held[dir] = on; };
      b.onpointerdown = set(true);
      b.onpointerup = b.onpointercancel = b.onlostpointercapture = b.onpointerleave = set(false);
      b.oncontextmenu = e => e.preventDefault();
      return b;
    }));
    g.drivers.push(newDriver(canvas));
    g.names.push((Array.isArray(names) && names[i]) || "Player " + (i+1));
    return el("div", {className:"lane-game"}, canvas, pad);
  }));
  $("arcadeHint").textContent = count === 1 ? "Arrow keys / W A S D or the buttons" : "Player 1: W A S D  •  Player 2: Arrow keys  •  or the buttons";
  $("arcadeOver").hidden = true;
  show("arcade");
  g.last = performance.now();
  g.raf = requestAnimationFrame(arcadeLoop);
}
function stopArcade(){
  if(game){ cancelAnimationFrame(game.raf); game = null; $("countdown").hidden = true; }
}
function arcadeLoop(now){
  const g = game;
  if(!g || g.over) return;
  const dt = Math.min(Math.max((now - g.last) / 1000, 0), .1);
  g.last = now;
  const paused = userPaused || !$("helpModal").hidden || !$("dashModal").hidden || !$("confirmModal").hidden;
  if(!paused){
    if(g.wait > 0){
      g.wait -= dt;
      const n = Math.ceil(g.wait / .7);
      $("countdown").hidden = n <= 0;
      if(n > 0 && n !== g.beep){ g.beep = n; $("countdown").replaceChildren(el("span", {textContent:String(n)})); Sound.beep(false); }
    }else{
      // fixed 60 steps a second, so the speed is the same on every screen
      g.acc += dt;
      while(g.acc >= 1/60){ g.acc -= 1/60; g.drivers.forEach(stepDriver); }
    }
  }
  g.drivers.forEach(drawDriver);
  if(g.drivers.every(d => d.dead)) return endArcade();
  g.raf = requestAnimationFrame(arcadeLoop);
}
function stepDriver(d){
  if(d.dead) return;
  const h = d.held;
  if(h.left) d.x = Math.max(10, d.x - 5);
  if(h.right) d.x = Math.min(CW - 10 - CAR_W, d.x + 5);
  if(h.up) d.y = Math.max(10, d.y - 3);
  if(h.down) d.y = Math.min(CH - CAR_H - 10, d.y + 3);
  d.ticks++;
  if(d.ticks % 20 === 0) d.score++;
  if(d.ticks % 500 === 0){ d.speed++; d.lineSpeed++; }
  d.lines = d.lines.map(y => y > CH ? -200 : y + d.lineSpeed);
  d.traffic.forEach(t => {
    if(t.y > CH){ t.y = -200; t.x = 10 + Math.random() * (CW - 20 - CAR_W); }
    t.y += d.speed;
    if(d.x < t.x + CAR_W && d.x + CAR_W > t.x && d.y < t.y + CAR_H && d.y + CAR_H > t.y) d.dead = true;
  });
  if(d.dead) Sound.bad();
}
// same car shape as the original CSS version: glass, lights and four tyres
function paintCar(c, x, y, color, oncoming){
  c.fillStyle = "grey";
  [12,42].forEach(dy => { c.fillRect(x-4, y+dy, 4, 12); c.fillRect(x+CAR_W, y+dy, 4, 12); });
  c.fillStyle = color; c.fillRect(x, y, CAR_W, CAR_H);
  c.fillStyle = "#484848"; c.fillRect(x+8, y+9, 24, 12); c.fillRect(x+8, y+39, 24, 12);
  c.fillStyle = oncoming ? "#f33" : "#efefef"; c.fillRect(x+4, y-4, 8, 6); c.fillRect(x+28, y-4, 8, 6);
  c.fillStyle = oncoming ? "#efefef" : "#f33"; c.fillRect(x+4, y+CAR_H-2, 8, 6); c.fillRect(x+28, y+CAR_H-2, 8, 6);
}
function drawDriver(d){
  const c = d.ctx;
  c.fillStyle = "#292929"; c.fillRect(0, 0, CW, CH);
  c.fillStyle = "rgba(255,255,255,.5)"; d.lines.forEach(y => c.fillRect(CW*.48, y, 12, 200));
  c.fillStyle = "red"; c.fillRect(0, 0, 8, CH); c.fillRect(CW-8, 0, 8, CH);
  paintCar(c, d.x, d.y, "#ffdf5a", false);
  d.traffic.forEach(t => paintCar(c, t.x, t.y, t.c, true));
  c.fillStyle = "#fff"; c.fillRect(16, 14, 140, 38);
  c.fillStyle = "#333"; c.font = "bold 24px system-ui, sans-serif"; c.textAlign = "left"; c.fillText("Score: " + d.score, 26, 41);
  if(d.dead){
    c.fillStyle = "rgba(0,0,0,.65)"; c.fillRect(0, 0, CW, CH);
    c.fillStyle = "#fff"; c.textAlign = "center"; c.font = "bold 36px system-ui, sans-serif";
    c.fillText("💥 Crashed!", CW/2, CH/2 - 20); c.fillText("Score: " + d.score, CW/2, CH/2 + 30);
  }
}
function endArcade(){
  const g = game;
  g.over = true;
  const [a,b] = g.drivers;
  $("arcadeTitle").textContent = g.count === 1 ? "Game over — Score " + a.score
    : a.score === b.score ? "🤝 Tie — both " + a.score : "🏆 Player " + (a.score > b.score ? 1 : 2) + " wins!";
  $("arcadeNames").replaceChildren(...g.drivers.map((d,i) => {
    const input = el("input", {type:"text", maxLength:14, value:g.names[i]});
    input.setAttribute("aria-label", "Name of player " + (i+1));
    input.oninput = () => g.names[i] = input.value;
    return el("div", {className:"player-row"}, el("strong", {textContent:"P" + (i+1) + " • " + d.score}), input);
  }));
  $("arcadeOver").hidden = false;
  $("arcadeOver").scrollIntoView({behavior:"smooth", block:"nearest"});
}
// Saves a finished game once: on Restart, Dashboard, Exit or closing the page
function saveArcade(){
  const g = game;
  if(!g || !g.over || g.saved) return;
  g.saved = true;
  const mode = g.count === 1 ? "single" : "dual";
  const names = g.names.map((n,i) => n.trim().slice(0,14) || "Player " + (i+1));
  writeStore(CAR_KEY + ".names", names);
  const all = loadCar();
  g.drivers.forEach((d,i) => {
    all.push({name:names[i], score:d.score, mode, date:Date.now()});
    logGame(names[i], mode === "dual" ? "Car Master Dual" : "Car Master Single", d.score, "survival score", []);
    if(d.score > 0) g.sent = Promise.all([g.sent, api({action:"arcade", name:names[i], score:d.score, mode}).catch(() => {})]);
  });
  writeStore(CAR_KEY, all.sort((x,y) => y.score - x.score).slice(0,50));
  pendingScores = g.sent || null;
}
let pendingScores = null;
function scoreTable(list){
  const seen = new Set();
  const best = list.slice().sort((a,b) => b.score - a.score).filter(x => {
    const k = String(x.name).toLowerCase();
    return !seen.has(k) && seen.add(k);
  }).slice(0,10);
  if(!best.length) return el("p", {className:"muted", textContent:"No scores yet."});
  return el("div", {className:"table-wrap"}, el("table", null,
    simpleRow(["#","Player","Best score","Mode","Date"], "th"),
    ...best.map((x,i) => simpleRow([["🥇","🥈","🥉"][i] || i+1, x.name, x.score, x.mode === "dual" ? "Dual" : "Single", new Date(x.date).toLocaleDateString()], "td"))));
}
function renderCarBoard(){
  $("carBoard").replaceChildren(el("p", {className:"muted", textContent:"This device"}), scoreTable(loadCar()));
}
$("arcadeAgain").onclick = () => { const n = game.count; saveArcade(); startArcade(n); };
window.addEventListener("pagehide", saveArcade);
function arcadeKey(e, down){
  if(!game || e.target.tagName === "INPUT" && !game.over) return false;
  if(game.over) return false;
  const k = e.key.toLowerCase();
  let used = false;
  game.drivers.forEach((d,i) => {
    const dir = KEYSETS[game.count === 1 ? "one" : i ? "p2" : "p1"][k];
    if(dir){ d.held[dir] = down; used = true; }
  });
  if(used) e.preventDefault();
  return used;
}
document.addEventListener("keydown", e => {
  if(!game) return;
  if(game.over && e.key === "Enter" && !e.repeat && e.target.tagName !== "BUTTON" && $("dashModal").hidden){ e.preventDefault(); $("arcadeAgain").click(); }
  else arcadeKey(e, true);
});
document.addEventListener("keyup", e => arcadeKey(e, false));
window.addEventListener("blur", () => { if(game) game.drivers.forEach(d => Object.keys(d.held).forEach(k => d.held[k] = false)); });

/* ========== PROFILE ========== */
const LOG_KEY = "mindbotTurboRace.log", NICK_KEY = "mindbotTurboRace.nick";
function logGame(name, type, score, detail, missed){
  const log = readStore(LOG_KEY, []);
  log.unshift({name, type, score, detail, missed:missed.map(m => ({q:m.q, a:m.a})), date:Date.now()});
  writeStore(LOG_KEY, log.slice(0,200));
}
function renderProfile(){
  const nick = $("nick").value.trim().toLowerCase();
  const mine = readStore(LOG_KEY, []).filter(g => String(g.name).toLowerCase() === nick);
  if(!mine.length){ $("profile").replaceChildren(el("p", {className:"muted", textContent:"Enter your nickname, then play. Your results will appear here."})); return; }
  const stat = (label, v) => el("div", null, el("b", {textContent:v}), el("span", {textContent:label}));
  const types = [...new Set(mine.map(g => g.type))];
  $("profile").replaceChildren(
    el("div", {className:"stats"}, stat("Total score", mine.reduce((t,g) => t + g.score, 0)), stat("Games played", mine.length), stat("Highest score", Math.max(...mine.map(g => g.score)))),
    el("div", {className:"table-wrap"}, el("table", null, simpleRow(["Game","Played","Best","Total"], "th"),
      ...types.map(t => { const l = mine.filter(g => g.type === t); return simpleRow([t, l.length, Math.max(...l.map(g => g.score)), l.reduce((a,g) => a + g.score, 0)], "td"); }))),
    el("h3", {textContent:"Recent results"}),
    el("ul", {className:"history"}, ...mine.slice(0,20).map(g => el("li", null,
      el("details", null,
        el("summary", null, el("span", {textContent:g.type}), " • " + g.score + " • " + new Date(g.date).toLocaleDateString()),
        el("div", {textContent:g.detail}),
        ...g.missed.map(m => el("div", {className:"muted", textContent:m.q + " → " + m.a})))))));
}
$("nick").value = readStore(NICK_KEY, "") || "";
function useNick(){ const v = $("nick").value.trim(); if(v){ setup.names[0] = v; $("onName").value = v; } }
$("nick").oninput = () => { writeStore(NICK_KEY, $("nick").value.trim()); useNick(); renderProfile(); };
useNick();
setInterval(() => { if(!$("dashModal").hidden && !document.hidden) renderNetBoard(); }, 10000);

/* ========== GAME BAR: pause, fullscreen, restart ========== */
let userPaused = false, began = 0;
const canPause = () => !!(race && race.phase !== "done") || !!(game && !game.over);
const busy = () => canPause() || !!(net && net.state && net.state.status !== "done");
function setPause(on){
  userPaused = on && canPause();
  $("pausebox").hidden = !userPaused;
  if(game) game.drivers.forEach(d => Object.keys(d.held).forEach(k => d.held[k] = false));
}
function goFull(){
  document.body.classList.add("full");
  const r = document.documentElement;
  if(r.requestFullscreen && !document.fullscreenElement) r.requestFullscreen().catch(() => {});
}
function exitFull(){
  document.body.classList.remove("full");
  if(document.fullscreenElement) document.exitFullscreen();
}
function goHome(action){
  if(net) leaveRoom();
  setPause(false); stopRace(); stopNet(); stopArcade(); exitFull();
  if(action === "online") openOnline(); else show("home");
}
$("gbHome").onclick = () => { if(busy()) ask("Your current game will be lost. Continue?", () => goHome("home")); else { saveArcade(); goHome("home"); } };
$("gbRestart").onclick = () => {
  const again = () => { setPause(false); if(game){ const n = game.count; saveArcade(); startArcade(n); } else startRace(); };
  if(canPause()) ask("Your current game will be lost. Continue?", again); else again();
};
$("gbPause").onclick = () => setPause(true);
$("resumeBtn").onclick = () => setPause(false);
$("gbFull").onclick = goFull;
$("gbExit").onclick = exitFull;
document.addEventListener("fullscreenchange", () => { if(!document.fullscreenElement) document.body.classList.remove("full"); });
document.addEventListener("click", e => { if(e.target.closest('#startBtn,#againBtn,#onJoinBtn,#onCreateBtn,[data-action="car1"],[data-action="car2"]')) goFull(); }, true);
document.addEventListener("visibilitychange", () => { if(document.hidden && canPause()) setPause(true); });
window.addEventListener("beforeunload", e => { if(busy()){ e.preventDefault(); e.returnValue = ""; } });
setInterval(() => {
  const inRace = !$("race").hidden, inArcade = !$("arcade").hidden, inNet = !!(net && net.started && net.state.status === "racing");
  const inResults = !$("results").hidden;
  $("gamebar").hidden = !(inRace || inArcade || inNet || inResults);
  document.body.classList.toggle("playing", !$("gamebar").hidden);
  $("gbPause").hidden = !canPause();
  $("gbRestart").hidden = inNet;   // an online race is shared, so one player cannot restart or pause it
  if(!canPause() && userPaused) setPause(false);
  if(!busy()) began = 0; else if(!began) began = Date.now();
  if(began && userPaused) began += 250;
  const score = game ? game.drivers.map(d => d.score).join(" | ") : race ? race.racers[0].score : net && net.me ? net.me.score : "";
  $("gbStatus").textContent = began ? "⏱ " + fmtTime((Date.now() - began) / 1000) + " • ⭐ " + score : "";
}, 250);

/* ========== LANGUAGE (English / नेपाली) ========== */
const NE = {"धेरै विद्यार्थी एकैपटक: create a room, share the code, up to 40 racers":"धेरै विद्यार्थी एकैपटक: कोठा बनाउनुहोस्, कोड दिनुहोस्, ४० जनासम्म","खेल्ने तरिका — rules, scoring, controls":"नियम, अंक र नियन्त्रण",
"Home":"गृहपृष्ठ","Dashboard":"ड्यासबोर्ड","🔊 Sound On":"🔊 आवाज खुला","🔇 Sound Off":"🔇 आवाज बन्द",
"Play, Learn & Race — Class 6 to 10 Educational Car Racing":"खेलौँ, सिकौँ र दौडौँ — कक्षा ६ देखि १० को शैक्षिक कार रेस",
"Single Player":"एक खेलाडी","Solo vs Auto Bot — Easy, Medium or Pro":"अटो बोटसँग — सजिलो, मध्यम वा कडा","Multiplayer":"बहु खेलाडी","2 to 4 friends on the same screen":"एउटै स्क्रिनमा २ देखि ४ साथी",
"Online Race — own phones":"अनलाइन रेस — आफ्नै फोन","Car Master — Single":"कार मास्टर — एकल","Dodge the traffic. No questions, just drive!":"ट्राफिक छल्दै गाडी चलाउनुहोस्!","Car Master — Dual":"कार मास्टर — दुई","2 players, side by side on one screen":"एउटै स्क्रिनमा २ खेलाडी",
"How to Play":"खेल्ने तरिका","Dashboard & Leaderboard":"ड्यासबोर्ड र लिडरबोर्ड","Top racers, wins, accuracy, history":"उत्कृष्ट खेलाडी, जित, शुद्धता, इतिहास",
"Class / कक्षा":"कक्षा","Subject / विषय":"विषय","Number of players":"खेलाडी संख्या","Bot difficulty":"बोटको स्तर","Racer names":"खेलाडीको नाम","← Back":"← पछाडि","🚦 Start Race":"🚦 रेस सुरु",
"Easy":"सजिलो","Medium":"मध्यम","Pro":"कडा","All Subjects":"सबै विषय","Mathematics":"गणित","Science":"विज्ञान","Computer Science":"कम्प्युटर विज्ञान","Nepal GK":"नेपाल सामान्य ज्ञान",
"← Back to Home":"← गृहपृष्ठमा","Restart Game":"फेरि सुरु","⏸ Pause":"⏸ रोक्नुहोस्","Fullscreen":"पूरा स्क्रिन","Exit Fullscreen":"पूरा स्क्रिन बन्द","Paused":"रोकिएको","▶ Resume":"▶ जारी राख्नुहोस्",
"✖ Quit":"✖ छोड्नुहोस्","✖ Exit":"✖ बाहिर","✖ Leave":"✖ छोड्नुहोस्","I'm ready ▶":"म तयार छु ▶","🔁 Race Again":"🔁 फेरि खेल्ने","🏆 Dashboard":"🏆 ड्यासबोर्ड","🏠 Home":"🏠 गृहपृष्ठ","➡️ Join Room":"➡️ कोठामा जानुहोस्","➕ Create Room":"➕ कोठा बनाउनुहोस्","🚦 Start for everyone":"🚦 सबैका लागि सुरु","🔗 Copy invite link":"🔗 निम्तो लिंक कपी",
"🌐 Online Race":"🌐 अनलाइन रेस","Or create a new room":"वा नयाँ कोठा बनाउनुहोस्","Room code / कोठा नम्बर":"कोठा नम्बर","Your name / तपाईंको नाम":"तपाईंको नाम",
"Developed by":"विकासकर्ता","View Portfolio":"पोर्टफोलियो हेर्नुहोस्","Made with ❤️ in Nepal":"नेपालमा ❤️ का साथ बनाइएको",
"🏆 Student Dashboard":"🏆 विद्यार्थी ड्यासबोर्ड","👤 My profile":"👤 मेरो प्रोफाइल","Nickname":"उपनाम","🏆 Live leaderboard":"🏆 प्रत्यक्ष लिडरबोर्ड","Total score":"कुल अंक","Games played":"खेलेका खेल","Highest score":"उच्चतम अंक","Recent results":"हालका नतिजा",
"Rank":"स्थान","Score":"अंक","Game":"खेल","Played":"खेलेको","Best":"उत्कृष्ट","Total":"जम्मा","Racer":"खेलाडी","Correct":"सही","Accuracy":"शुद्धता","Time":"समय","Distance":"दूरी",
"Solo race":"एकल रेस","Friends race":"साथी रेस","Online race":"अनलाइन रेस","Car Master Single":"कार मास्टर एकल","Car Master Dual":"कार मास्टर दुई",
"Your current game will be lost. Continue?":"अहिलेको खेल हराउनेछ। अगाडि बढ्ने?","Cancel":"रद्द","Yes":"हो","🗑 Clear Records":"🗑 रेकर्ड मेटाउनुहोस्",
"Play an online race to get a rank.":"स्थान पाउन अनलाइन रेस खेल्नुहोस्।","No online races yet.":"अहिलेसम्म अनलाइन रेस छैन।","Enter your nickname, then play. Your results will appear here.":"उपनाम लेखेर खेल्नुहोस्। नतिजा यहाँ देखिनेछ।"};
let lang = readStore("mindbotTurboRace.lang", "en"), seenText = new WeakMap();
const SKIP = "script,style,#qText,#qTextNp,#options,#onQ,#onQNp,#onOptions,.who,.lane-label,#lobbyNames";
function translate(){
  watcher.disconnect();
  const w = document.createTreeWalker(document.body, NodeFilter.SHOW_TEXT);
  let n;
  while((n = w.nextNode())){
    if(n.parentElement.closest(SKIP)) continue;
    let o = seenText.get(n);
    if(!o || n.nodeValue !== o.shown) o = {en:n.nodeValue};
    const key = o.en.trim();
    o.shown = lang === "ne" && NE[key] ? o.en.replace(key, NE[key]) : o.en;
    if(n.nodeValue !== o.shown) n.nodeValue = o.shown;
    seenText.set(n, o);
  }
  document.documentElement.lang = lang;
  $("langBtn").textContent = lang === "ne" ? "English" : "नेपाली";
  watcher.observe(document.body, {subtree:true, childList:true, characterData:true});
}
const watcher = new MutationObserver(translate);
$("langBtn").onclick = () => { lang = lang === "ne" ? "en" : "ne"; writeStore("mindbotTurboRace.lang", lang); translate(); };
translate();

/* ========== EVENTS ========== */
document.addEventListener("click", e => {
  const close = e.target.closest("[data-close]");
  if(close){ closeModal(close.closest(".overlay").id); return; }
  if(e.target.id === "helpModal" || e.target.id === "dashModal"){ closeModal(e.target.id); return; }
  const a = e.target.closest("[data-action]");
  if(!a) return;
  const action = a.dataset.action;
  e.preventDefault();
  if((action === "home" || action === "online") && busy()){ ask("Your current game will be lost. Continue?", () => goHome(action)); return; }
  // leaving a finished or running Car Master game
  if(game && action !== "help" && (action !== "dashboard" || game.over)){ saveArcade(); if(action !== "dashboard") stopArcade(); }
  if(action === "solo" || action === "multi") openSetup(action);
  else if(action === "help") openModal("helpModal");
  else if(action === "dashboard"){ if(canPause()) setPause(true); renderDashboard(); renderCarBoard(); renderNetBoard(); renderProfile(); openModal("dashModal"); }
  else if(action === "home"){ stopRace(); stopNet(); show("home"); }
  else if(action === "online"){ stopRace(); stopNet(); openOnline(); }
  else if(action === "car1" || action === "car2"){ stopRace(); stopNet(); startArcade(action === "car1" ? 1 : 2); }
  else if(action === "onLeave") ask("Leave this online race?", () => { leaveRoom(); show("home"); });
});
$("muteBtn").onclick = () => { Sound.toggle(); paintMute(); };
$("startBtn").onclick = startRace;
$("againBtn").onclick = startRace;
$("quitBtn").onclick = () => ask("Quit this race? It will not be saved.", () => { stopRace(); show("home"); });
$("clearBtn").onclick = () => ask("Delete all saved race records? This cannot be undone.", () => {
  try{ localStorage.removeItem(STORE_KEY); localStorage.removeItem(CAR_KEY); localStorage.removeItem(LOG_KEY); }catch(e){}
  renderDashboard(); renderCarBoard(); renderProfile();
});
$("confirmYes").onclick = () => closeConfirm(true);
$("confirmNo").onclick = () => closeConfirm(false);
$("subjectSel").append(...Object.entries(SUBJECTS).map(([v,t]) => el("option", {value:v, textContent:t})));
$("subjectSel").onchange = e => setup.subject = e.target.value;

document.addEventListener("keydown", e => {
  if(e.key === "Escape"){
    if(!$("confirmModal").hidden) closeConfirm(false);
    else ["helpModal","dashModal"].forEach(id => { if(!$(id).hidden) closeModal(id); });
    return;
  }
  const local = race && race.phase === "question", remote = net && net.asking;
  if((!local && !remote) || e.repeat || e.ctrlKey || e.metaKey || e.altKey || e.target.tagName === "INPUT") return;
  const k = e.key.toLowerCase();
  let i = "1234".indexOf(k);
  if(i < 0) i = "abcd".indexOf(k);
  if(k.length === 1 && i >= 0){
    const b = $(local ? "options" : "onOptions").children[i];
    if(b) b.click();
  }
});
window.addEventListener("resize", () => { if(race) race.racers.forEach(drawRacer); });

$("heroRoad").innerHTML = carSVG(CARS[0].color) + carSVG(CARS[1].color);
paintMute();

// invite link (?room=123456) and rejoin after a page refresh
const saved = session.get();
const invited = new URLSearchParams(location.search).get("room");
if(saved && (!invited || invited === saved.code)){
  openOnline();
  api({action:"sync", ...saved}).then(state => connect(saved, state)).catch(e => { session.set(null); $("onError").textContent = e.message; });
}else if(/^\d{6}$/.test(invited || "")){
  openOnline();
  $("onCode").value = invited;
}
})();
</script>
</body>
</html>
