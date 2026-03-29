<?php
session_start();
include("config.php");

if(!isset($_SESSION['username'])){
    header("Location: login.php");
    exit();
}

$subject_id = $_GET['subject_id'];

$sub_result   = mysqli_query($conn, "SELECT subject_name FROM subjects WHERE id='$subject_id'");
$sub_row      = mysqli_fetch_assoc($sub_result);
$subject_name = $sub_row['subject_name'];

if(isset($_POST['send'])){
    $message = $_POST['message'];
    $user_id = $_SESSION['user_id'];
    $safe_msg  = mysqli_real_escape_string($conn, $message);
    if($safe_msg !== ""){
        $sql = "INSERT INTO messages (user_id, subject_id, message)
                VALUES ('$user_id', '$subject_id', '$safe_msg')";
        mysqli_query($conn, $sql);
    }
    // Clear typing when message sent
    mysqli_query($conn, "DELETE FROM typing WHERE user_id='$user_id' AND subject_id='$subject_id'");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?php echo htmlspecialchars($subject_name); ?> — ChatSpace</title>
<link href="https://fonts.googleapis.com/css2?family=Syne:wght@700;800&family=DM+Sans:wght@400;500&display=swap" rel="stylesheet">
<style>
*,*::before,*::after{margin:0;padding:0;box-sizing:border-box;}
:root{
  --accent:#7c6af7;--accent2:#f76a8c;
  --dark:#0d0d14;--card:#13131f;--card2:#1c1c2e;
  --border:rgba(255,255,255,0.08);--text:#e8e8f0;--muted:#5a5a72;
}
html,body{height:100%;overflow:hidden;}
body{background:var(--dark);font-family:'DM Sans',sans-serif;color:var(--text);display:flex;flex-direction:column;}
body::before,body::after{content:"";position:fixed;border-radius:50%;filter:blur(100px);opacity:0.1;pointer-events:none;animation:drift 14s ease-in-out infinite alternate;}
body::before{width:500px;height:500px;background:var(--accent);top:-200px;left:-100px;}
body::after{width:400px;height:400px;background:var(--accent2);bottom:-150px;right:-100px;animation-delay:-7s;}
@keyframes drift{from{transform:translate(0,0);}to{transform:translate(35px,25px);}}
.grid-bg{position:fixed;inset:0;pointer-events:none;background-image:linear-gradient(rgba(255,255,255,0.018) 1px,transparent 1px),linear-gradient(90deg,rgba(255,255,255,0.018) 1px,transparent 1px);background-size:40px 40px;}

/* NAVBAR */
.navbar{position:relative;z-index:100;background:rgba(13,13,20,0.92);backdrop-filter:blur(20px);border-bottom:1px solid var(--border);height:60px;padding:0 20px;display:flex;align-items:center;justify-content:space-between;flex-shrink:0;}
.nav-left{display:flex;align-items:center;gap:12px;}
.back-btn{display:flex;align-items:center;gap:5px;padding:6px 12px;background:rgba(255,255,255,0.05);border:1px solid var(--border);border-radius:8px;color:var(--muted);text-decoration:none;font-size:13px;transition:all 0.2s;}
.back-btn:hover{background:rgba(255,255,255,0.09);color:var(--text);}
.room-pill{display:flex;align-items:center;gap:10px;}
.room-dot{width:34px;height:34px;background:linear-gradient(135deg,var(--accent),var(--accent2));border-radius:9px;display:flex;align-items:center;justify-content:center;font-size:15px;}
.room-label{font-family:'Syne',sans-serif;font-weight:700;font-size:15px;letter-spacing:-0.3px;}
.room-sub{font-size:11px;color:var(--muted);}
.user-chip{display:flex;align-items:center;gap:7px;background:var(--card2);border:1px solid var(--border);border-radius:50px;padding:4px 12px 4px 5px;font-size:13px;}
.av{width:26px;height:26px;border-radius:50%;background:linear-gradient(135deg,var(--accent),var(--accent2));display:flex;align-items:center;justify-content:center;font-family:'Syne',sans-serif;font-weight:700;font-size:11px;color:#fff;}

/* CHAT */
.chat-body{flex:1;overflow:hidden;display:flex;flex-direction:column;position:relative;z-index:1;max-width:780px;width:100%;margin:0 auto;padding:0 16px;}
#chat-box{flex:1;overflow-y:auto;padding:20px 4px 8px;display:flex;flex-direction:column;gap:2px;scroll-behavior:smooth;}
#chat-box::-webkit-scrollbar{width:3px;}
#chat-box::-webkit-scrollbar-thumb{background:rgba(255,255,255,0.08);border-radius:99px;}

/* date sep */
.date-sep{display:flex;align-items:center;gap:10px;margin:14px 0 6px;color:var(--muted);font-size:11px;letter-spacing:0.5px;}
.date-sep::before,.date-sep::after{content:"";flex:1;height:1px;background:var(--border);}

/* bubbles */
.msg-row{display:flex;align-items:flex-end;gap:8px;margin-bottom:3px;}
.msg-row.self{flex-direction:row-reverse;}
.msg-av{width:30px;height:30px;flex-shrink:0;border-radius:50%;background:linear-gradient(135deg,#667eea,#764ba2);display:flex;align-items:center;justify-content:center;font-family:'Syne',sans-serif;font-weight:700;font-size:11px;color:#fff;}
.msg-row.self .msg-av{background:linear-gradient(135deg,var(--accent),var(--accent2));}
.bubble{max-width:62%;padding:10px 14px 8px;border-radius:18px;font-size:14px;line-height:1.55;word-break:break-word;}
.msg-row.other .bubble{background:var(--card2);border:1px solid var(--border);border-bottom-left-radius:4px;}
.msg-row.self .bubble{background:linear-gradient(135deg,var(--accent),#9b7ff7);border-bottom-right-radius:4px;color:#fff;}
.bubble .who{font-size:11px;font-weight:600;color:var(--accent);font-family:'Syne',sans-serif;margin-bottom:3px;}
.msg-row.self .bubble .who{display:none;}
.bubble .ts{font-size:10px;opacity:0.45;text-align:right;margin-top:4px;}

/* ── TYPING INDICATOR ── */
.typing-indicator{
    height:36px;
    display:flex;
    align-items:center;
    gap:8px;
    padding:0 4px;
    flex-shrink:0;
}
.typing-text{
    font-size:12px;
    color:var(--muted);
    font-style:italic;
    display:flex;
    align-items:center;
    gap:6px;
    opacity:0;
    transform:translateY(4px);
    transition:opacity 0.3s, transform 0.3s;
}
.typing-text.visible{
    opacity:1;
    transform:translateY(0);
}
.typing-dots{
    display:flex;
    gap:3px;
    align-items:center;
}
.typing-dots span{
    width:5px;height:5px;
    border-radius:50%;
    background:var(--muted);
    display:inline-block;
    animation:tdot 1.4s infinite ease-in-out;
}
.typing-dots span:nth-child(2){animation-delay:0.2s;}
.typing-dots span:nth-child(3){animation-delay:0.4s;}
@keyframes tdot{
    0%,60%,100%{transform:translateY(0);opacity:0.4;}
    30%{transform:translateY(-5px);opacity:1;}
}

/* INPUT AREA */
.input-area{flex-shrink:0;padding:4px 0 18px;position:relative;z-index:10;}
.emoji-panel{display:none;flex-wrap:wrap;gap:5px;background:var(--card2);border:1px solid var(--border);border-radius:14px;padding:12px;margin-bottom:8px;}
.emoji-panel.open{display:flex;}
.ep-btn{font-size:20px;cursor:pointer;padding:4px 5px;border-radius:6px;transition:background 0.15s;background:none;border:none;}
.ep-btn:hover{background:rgba(255,255,255,0.08);}
.input-bar{display:flex;align-items:center;gap:6px;background:var(--card);border:1px solid var(--border);border-radius:16px;padding:6px 6px 6px 12px;transition:border-color 0.2s;}
.input-bar:focus-within{border-color:rgba(124,106,247,0.45);}
.tool-btn{width:36px;height:36px;border-radius:9px;background:none;border:none;color:var(--muted);cursor:pointer;display:flex;align-items:center;justify-content:center;transition:background 0.15s,color 0.15s;flex-shrink:0;}
.tool-btn:hover{background:rgba(255,255,255,0.07);color:var(--text);}
.tool-btn.active{color:var(--accent);}
.msg-input{flex:1;background:none;border:none;outline:none;color:var(--text);font-family:'DM Sans',sans-serif;font-size:14px;}
.msg-input::placeholder{color:var(--muted);}
.send-btn{width:38px;height:38px;border-radius:10px;border:none;background:linear-gradient(135deg,var(--accent),#9b7ff7);color:#fff;cursor:pointer;flex-shrink:0;display:flex;align-items:center;justify-content:center;transition:opacity 0.2s,transform 0.15s;}
.send-btn:hover{opacity:0.88;transform:scale(1.05);}
.send-btn:active{transform:scale(0.96);}
</style>
</head>
<body>
<div class="grid-bg"></div>

<!-- NAVBAR -->
<nav class="navbar">
  <div class="nav-left">
    <a href="dashboard.php" class="back-btn">
      <svg width="13" height="13" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><polyline points="15 18 9 12 15 6"/></svg>
      Back
    </a>
    <div class="room-pill">
      <div class="room-dot">💬</div>
      <div>
        <div class="room-label"><?php echo htmlspecialchars($subject_name); ?></div>
        <div class="room-sub">Chat Room</div>
      </div>
    </div>
  </div>
  <div class="user-chip">
    <div class="av"><?php echo strtoupper(substr($_SESSION['username'],0,1)); ?></div>
    <?php echo htmlspecialchars($_SESSION['username']); ?>
  </div>
</nav>

<!-- CHAT BODY -->
<div class="chat-body">
  <div id="chat-box"></div>

  <!-- TYPING INDICATOR -->
  <div class="typing-indicator">
    <div class="typing-text" id="typingText">
      <div class="typing-dots">
        <span></span><span></span><span></span>
      </div>
      <span id="typingLabel">Someone is typing...</span>
    </div>
  </div>

  <!-- INPUT -->
  <div class="input-area">
    <div class="emoji-panel" id="emojiPanel">
      <?php
      $emojis=['😀','😂','😍','🥰','😎','🤔','😅','🙏','👍','❤️','🔥','✨','🎉','💯','👏','🤣','😭','😊','🥳','💪','🙈','😜','🤯','👀','💀','🫡','😤','🥺','🫶','⚡','😆','🤩','😇','🥹','😋','🤝','👋','🎊','💥','🌟'];
      foreach($emojis as $e) echo "<button class='ep-btn' onclick=\"insertEmoji('$e')\">$e</button>";
      ?>
    </div>

    <form id="msgForm" onsubmit="sendMsg(event)">
      <div class="input-bar">
        <button type="button" class="tool-btn" id="emojiToggle" onclick="toggleEmoji()" title="Emoji">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="M8 14s1.5 2 4 2 4-2 4-2"/><line x1="9" y1="9" x2="9.01" y2="9"/><line x1="15" y1="9" x2="15.01" y2="9"/></svg>
        </button>
        <input type="text" class="msg-input" id="msgInput"
               placeholder="Type a message..." autocomplete="off"
               oninput="onTyping()"
               onblur="stopTyping()">
        <button type="submit" class="send-btn">
          <svg width="15" height="15" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><line x1="22" y1="2" x2="11" y2="13"/><polygon points="22 2 15 22 11 13 2 9 22 2"/></svg>
        </button>
      </div>
    </form>
  </div>
</div>

<script>
const ME         = "<?php echo addslashes($_SESSION['username']); ?>";
const SUBJECT_ID = "<?php echo $subject_id; ?>";
let typingTimer  = null;
let isTyping     = false;

// ── Load messages ──
function loadMessages(){
  var xhr = new XMLHttpRequest();
  xhr.open("GET","fetch_messages.php?subject_id="+SUBJECT_ID,true);
  xhr.onload = function(){
    var box = document.getElementById("chat-box");
    var atBottom = box.scrollHeight - box.scrollTop - box.clientHeight < 80;
    box.innerHTML = this.responseText;
    if(atBottom) box.scrollTop = box.scrollHeight;
  };
  xhr.send();
}

// ── Send message ──
function sendMsg(e){
  e.preventDefault();
  var input = document.getElementById("msgInput");
  var msg   = input.value.trim();
  if(!msg) return;

  var xhr = new XMLHttpRequest();
  xhr.open("POST","chat.php?subject_id="+SUBJECT_ID,true);
  xhr.setRequestHeader("Content-Type","application/x-www-form-urlencoded");
  xhr.onload = function(){ loadMessages(); };
  xhr.send("message="+encodeURIComponent(msg)+"&send=1");

  input.value = "";
  stopTyping();
  closeEmoji();
}

// ── Typing indicator ──
function onTyping(){
  if(!isTyping){
    isTyping = true;
    sendTypingStatus('typing');
  }
  clearTimeout(typingTimer);
  typingTimer = setTimeout(stopTyping, 3000);
}

function stopTyping(){
  if(isTyping){
    isTyping = false;
    sendTypingStatus('stop');
  }
  clearTimeout(typingTimer);
}

function sendTypingStatus(action){
  var xhr = new XMLHttpRequest();
  xhr.open("POST","typing_handler.php",true);
  xhr.setRequestHeader("Content-Type","application/x-www-form-urlencoded");
  xhr.send("subject_id="+SUBJECT_ID+"&action="+action);
}

// ── Poll who is typing ──
function checkTyping(){
  var xhr = new XMLHttpRequest();
  xhr.open("GET","fetch_typing.php?subject_id="+SUBJECT_ID,true);
  xhr.onload = function(){
    var label = document.getElementById("typingLabel");
    var text  = document.getElementById("typingText");
    var resp  = this.responseText.trim();

    if(resp !== ""){
      label.textContent = resp + "...";
      text.classList.add("visible");
    } else {
      text.classList.remove("visible");
    }
  };
  xhr.send();
}

// ── Emoji picker ──
function toggleEmoji(){
  document.getElementById("emojiPanel").classList.toggle("open");
  document.getElementById("emojiToggle").classList.toggle("active");
}
function closeEmoji(){
  document.getElementById("emojiPanel").classList.remove("open");
  document.getElementById("emojiToggle").classList.remove("active");
}
function insertEmoji(e){
  var input = document.getElementById("msgInput");
  var pos   = input.selectionStart || input.value.length;
  input.value = input.value.slice(0,pos) + e + input.value.slice(pos);
  input.focus();
  onTyping();
}

document.addEventListener("click",function(e){
  var panel  = document.getElementById("emojiPanel");
  var toggle = document.getElementById("emojiToggle");
  if(!panel.contains(e.target) && !toggle.contains(e.target)){
    panel.classList.remove("open");
    toggle.classList.remove("active");
  }
});

// ── Intervals ──
setInterval(loadMessages, 2000);
setInterval(checkTyping,  1500);
loadMessages();
checkTyping();
</script>
</body>
</html>