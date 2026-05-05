<?php
$pageTitle = 'Our Services';
$pageDesc = 'Layanan cuci sepatu profesional Washoe: Standard Clean, Deep Clean, dan Express Clean.';
require_once 'config/app.php';

$db = getDB();
$services = $db->query("SELECT * FROM services WHERE is_active = 1 ORDER BY price ASC")->fetchAll();

require_once 'includes/header.php';
?>

<section class="section user-page">
    <div class="container">
        <div class="section-header fade-in">
            <span class="section-subtitle"><i class="fas fa-spray-can-sparkles"></i> Our Services</span>
            <h2 class="section-title">Layanan Cuci Sepatu</h2>
            <p class="section-desc">Pilih layanan yang sesuai dengan kebutuhan sepatumu. Semua layanan include pickup & delivery.</p>
        </div>
        <div class="services-grid">
            <?php 
            $icons = ['fa-spray-can', 'fa-spray-can-sparkles', 'fa-bolt'];
            foreach ($services as $i => $service): 
            ?>
            <div class="card service-card fade-in <?= $i == 1 ? 'featured' : '' ?>">
                <div class="service-icon">
                    <i class="fas <?= $icons[$i] ?? 'fa-spray-can' ?>"></i>
                </div>
                <h3><?= sanitize($service['name']) ?></h3>
                <div class="service-price">
                    <span class="amount"><?= number_format($service['price']/1000, 0) ?>K</span>
                    <span class="unit">/ pair</span>
                </div>
                <span class="service-duration"><i class="fas fa-clock"></i> <?= sanitize($service['duration']) ?></span>
                <p style="color: var(--text-secondary); font-size: 0.9rem; margin: 16px 0; line-height: 1.6;">
                    <?= sanitize($service['description']) ?>
                </p>
                <ul class="service-features">
                    <?php foreach (explode('|', $service['features']) as $feature): ?>
                    <li><i class="fas fa-check"></i> <?= sanitize($feature) ?></li>
                    <?php endforeach; ?>
                </ul>
                <?php if (isLoggedIn()): ?>
                    <a href="<?= url('/user/booking.php?service=' . $service['id']) ?>" class="btn btn-primary btn-block">Book Now</a>
                <?php else: ?>
                    <a href="<?= url('/register.php') ?>" class="btn btn-primary btn-block">Book Now</a>
                <?php endif; ?>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- AI Recommendation Chatbot -->
<div id="aiChatBtn" class="ai-chat-btn" onclick="toggleAiChat()">
    <i class="fas fa-robot"></i>
    <span class="ai-chat-btn-label">Bantu Pilih</span>
</div>

<div id="aiChatBox" class="ai-chatbox">
    <div class="ai-chatbox-header">
        <div style="display: flex; align-items: center; gap: 10px;">
            <div class="ai-avatar"><i class="fas fa-robot"></i></div>
            <div>
                <strong>Washoe AI</strong>
                <div style="font-size: 0.7rem; color: rgba(255,255,255,0.7);">Shoe Cleaning Assistant</div>
            </div>
        </div>
        <button onclick="toggleAiChat()" class="ai-close"><i class="fas fa-times"></i></button>
    </div>
    <div class="ai-chatbox-body" id="aiChatBody">
        <!-- Chat messages will be injected here -->
    </div>
</div>

<style>
.ai-chat-btn {
    position: fixed; bottom: 28px; right: 28px; z-index: 999;
    background: linear-gradient(135deg, #3b82f6, #6366f1);
    color: white; border: none; border-radius: 50px;
    padding: 14px 22px; cursor: pointer; font-size: 1rem;
    display: flex; align-items: center; gap: 10px;
    box-shadow: 0 6px 25px rgba(59, 130, 246, 0.4);
    transition: all 0.3s ease; font-weight: 600;
}
.ai-chat-btn:hover { transform: translateY(-3px); box-shadow: 0 10px 35px rgba(59,130,246,0.5); }
.ai-chatbox {
    position: fixed; bottom: 90px; right: 28px; z-index: 1000;
    width: 380px; max-height: 520px; border-radius: 20px;
    background: var(--bg-card); border: 1px solid var(--border-color);
    box-shadow: 0 20px 60px rgba(0,0,0,0.5);
    display: none; flex-direction: column; overflow: hidden;
}
.ai-chatbox.active { display: flex; animation: slideUp 0.3s ease; }
@keyframes slideUp { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }
.ai-chatbox-header {
    background: linear-gradient(135deg, #3b82f6, #6366f1);
    padding: 16px 20px; display: flex; justify-content: space-between; align-items: center;
    color: white;
}
.ai-avatar {
    width: 36px; height: 36px; background: rgba(255,255,255,0.2);
    border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 1.1rem;
}
.ai-close { background: none; border: none; color: white; font-size: 1.1rem; cursor: pointer; opacity: 0.8; }
.ai-close:hover { opacity: 1; }
.ai-chatbox-body {
    padding: 16px; overflow-y: auto; flex: 1; max-height: 420px;
    display: flex; flex-direction: column; gap: 12px;
}
.ai-msg { padding: 12px 16px; border-radius: 16px; font-size: 0.85rem; line-height: 1.6; max-width: 90%; animation: fadeIn 0.3s ease; }
@keyframes fadeIn { from { opacity: 0; transform: translateY(6px); } to { opacity: 1; transform: translateY(0); } }
.ai-msg.bot { background: var(--bg-dark); border: 1px solid var(--border-color); align-self: flex-start; border-bottom-left-radius: 4px; }
.ai-msg.user { background: linear-gradient(135deg, #3b82f6, #6366f1); color: white; align-self: flex-end; border-bottom-right-radius: 4px; }
.ai-options { display: flex; flex-wrap: wrap; gap: 8px; margin-top: 8px; }
.ai-opt-btn {
    background: var(--bg-dark); border: 1px solid var(--border-color);
    color: var(--text-primary); padding: 8px 14px; border-radius: 20px;
    font-size: 0.78rem; cursor: pointer; transition: all 0.2s; font-weight: 500;
}
.ai-opt-btn:hover { border-color: #3b82f6; background: rgba(59,130,246,0.1); color: #60a5fa; }
.ai-result {
    background: var(--bg-dark); border: 1px solid var(--border-color);
    border-radius: 14px; padding: 16px; margin-top: 8px;
}
.ai-result h4 { color: #60a5fa; font-size: 0.95rem; margin-bottom: 6px; }
.ai-result .price { color: var(--success); font-weight: 700; font-size: 1.1rem; }
.ai-result .book-link {
    display: inline-block; background: linear-gradient(135deg, #3b82f6, #6366f1);
    color: white; padding: 8px 18px; border-radius: 20px; text-decoration: none;
    font-size: 0.8rem; font-weight: 600; margin-top: 10px; transition: all 0.2s;
}
.ai-result .book-link:hover { transform: translateY(-1px); }
.ai-typing { display: flex; gap: 4px; padding: 10px 16px; }
.ai-typing span { width: 7px; height: 7px; background: var(--text-muted); border-radius: 50%; animation: typingDot 1.4s infinite; }
.ai-typing span:nth-child(2) { animation-delay: 0.2s; }
.ai-typing span:nth-child(3) { animation-delay: 0.4s; }
@keyframes typingDot { 0%, 60%, 100% { transform: translateY(0); opacity: 0.4; } 30% { transform: translateY(-4px); opacity: 1; } }
</style>

<script>
const aiAnswers = {};
const aiQuestions = [
    { key: 'condition', text: 'Halo! 👋 Aku Washoe AI. Aku bantu pilih paket cleaning yang cocok ya!\n\nSeberapa kotor sepatu kamu?', options: [
        { label: '🌟 Ringan (debu biasa)', value: 'ringan' },
        { label: '⚠️ Sedang (noda terlihat)', value: 'sedang' },
        { label: '🔴 Berat (sangat kotor)', value: 'berat' }
    ]},
    { key: 'material', text: 'Oke! Material sepatu kamu apa?', options: [
        { label: '👟 Canvas/Kanvas', value: 'canvas' },
        { label: '🥿 Kulit (Leather)', value: 'leather' },
        { label: '🧤 Suede/Nubuck', value: 'suede' },
        { label: '🏃 Mesh/Knit', value: 'mesh' }
    ]},
    { key: 'stain', text: 'Jenis kotoran utamanya apa?', options: [
        { label: '💨 Debu & tanah', value: 'debu' },
        { label: '☕ Noda (makanan/minuman)', value: 'noda' },
        { label: '🍄 Jamur/bau', value: 'jamur' }
    ]},
    { key: 'urgency', text: 'Seberapa urgent butuhnya?', options: [
        { label: '🕐 Santai (bisa tunggu)', value: 'santai' },
        { label: '⚡ Butuh cepat!', value: 'cepat' }
    ]},
    { key: 'budget', text: 'Dan terakhir, budget kamu gimana?', options: [
        { label: '💰 Hemat', value: 'hemat' },
        { label: '💳 Standar', value: 'normal' },
        { label: '💎 Premium', value: 'premium' }
    ]}
];
let currentQ = 0;

function toggleAiChat() {
    const box = document.getElementById('aiChatBox');
    box.classList.toggle('active');
    if (box.classList.contains('active') && currentQ === 0) {
        showQuestion(0);
    }
}

function addBotMsg(text, extra = '') {
    const body = document.getElementById('aiChatBody');
    const div = document.createElement('div');
    div.className = 'ai-msg bot';
    div.innerHTML = text.replace(/\n/g, '<br>') + extra;
    body.appendChild(div);
    body.scrollTop = body.scrollHeight;
}

function addUserMsg(text) {
    const body = document.getElementById('aiChatBody');
    const div = document.createElement('div');
    div.className = 'ai-msg user';
    div.textContent = text;
    body.appendChild(div);
    body.scrollTop = body.scrollHeight;
}

function showTyping() {
    const body = document.getElementById('aiChatBody');
    const div = document.createElement('div');
    div.className = 'ai-msg bot ai-typing-msg';
    div.innerHTML = '<div class="ai-typing"><span></span><span></span><span></span></div>';
    body.appendChild(div);
    body.scrollTop = body.scrollHeight;
}

function removeTyping() {
    const el = document.querySelector('.ai-typing-msg');
    if(el) el.remove();
}

function showQuestion(idx) {
    const q = aiQuestions[idx];
    let optionsHtml = '<div class="ai-options">';
    q.options.forEach(o => {
        optionsHtml += `<button class="ai-opt-btn" onclick="answerQ('${q.key}','${o.value}','${o.label}')">${o.label}</button>`;
    });
    optionsHtml += '</div>';
    addBotMsg(q.text, optionsHtml);
}

function answerQ(key, value, label) {
    aiAnswers[key] = value;
    // Remove options buttons
    document.querySelectorAll('.ai-options').forEach(el => el.remove());
    addUserMsg(label);
    currentQ++;
    
    if (currentQ < aiQuestions.length) {
        showTyping();
        setTimeout(() => { removeTyping(); showQuestion(currentQ); }, 800);
    } else {
        showTyping();
        setTimeout(() => { removeTyping(); getRecommendation(); }, 1200);
    }
}

function fmtRp(n) { return new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', minimumFractionDigits: 0 }).format(n); }

function getRecommendation() {
    fetch('<?= url("/api/ai_recommend.php") ?>', {
        method: 'POST',
        headers: {'Content-Type': 'application/json'},
        body: JSON.stringify({ answers: aiAnswers })
    })
    .then(r => r.json())
    .then(data => {
        if (data.success) {
            const b = data.best;
            let resultHtml = `<div class="ai-result">` +
                `<div style="font-size: 0.75rem; color: var(--text-muted); margin-bottom: 4px;">🏆 Rekomendasi untukmu:</div>` +
                `<h4>${b.name}</h4>` +
                `<div class="price">${fmtRp(b.price)}/pair</div>` +
                `<div style="font-size: 0.78rem; color: var(--text-muted); margin-top: 6px;">⏱ ${b.duration}</div>` +
                `<div style="font-size: 0.8rem; margin-top: 8px; color: var(--text-secondary);">${b.description}</div>`;
            
            <?php if (isLoggedIn()): ?>
            resultHtml += `<a href="<?= url('/user/booking.php') ?>?service=${b.id}" class="book-link"><i class="fas fa-shopping-cart"></i> Book ${b.name}</a>`;
            <?php else: ?>
            resultHtml += `<a href="<?= url('/register.php') ?>" class="book-link"><i class="fas fa-user-plus"></i> Daftar untuk Book</a>`;
            <?php endif; ?>
            
            resultHtml += `</div>`;
            addBotMsg(`Berdasarkan analisis — ${data.reason} — aku rekomendasikan:`, resultHtml);
            
            // Show reset option
            setTimeout(() => {
                addBotMsg('Mau coba lagi? 🔄', '<div class="ai-options"><button class="ai-opt-btn" onclick="resetAiChat()">🔄 Mulai Ulang</button></div>');
            }, 600);
        }
    });
}

function resetAiChat() {
    currentQ = 0;
    Object.keys(aiAnswers).forEach(k => delete aiAnswers[k]);
    document.getElementById('aiChatBody').innerHTML = '';
    showQuestion(0);
}
</script>

<?php require_once 'includes/footer.php'; ?>
