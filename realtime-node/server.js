const express = require('express');
const http = require('http');
const { Server } = require('socket.io');
const Redis = require('ioredis');
const cors = require('cors');

const app = express();
app.use(cors());

app.get('/', (req, res) => {
    res.send(`
        <!DOCTYPE html>
        <html lang="id">
        <head>
            <meta charset="UTF-8">
            <title>Live Monitor — EventFlow QR</title>
            <script src="/socket.io/socket.io.js"></script>
            <style>
                body { font-family: system-ui, sans-serif; background: #0f172a; color: #e2e8f0; padding: 2rem; }
                h1 { margin-top: 0; color: #38bdf8; }
                .status { font-size: 0.9rem; color: #4ade80; margin-bottom: 1rem; }
                #logs { display: flex; flex-direction: column; gap: 0.75rem; }
                .card { background: #1e293b; padding: 1rem; border-radius: 8px; border-left: 4px solid #22c55e; }
                .time { color: #94a3b8; font-size: 0.85rem; }
            </style>
        </head>
        <body>
            <h1>Live Check-In Monitor (Node.js + Socket.io)</h1>
            <div class="status" id="status">● Menghubungkan...</div>
            <div id="logs"><p style="color:#64748b">Menunggu data check-in dari Laravel...</p></div>

            <script>
                const socket = io();
                const logs = document.getElementById('logs');
                const status = document.getElementById('status');
                let first = true;

                socket.on('connect', () => {
                    status.textContent = '● Terhubung ke Server Real-Time (Port 3000)';
                });

                socket.on('ticket:checked-in', (data) => {
                    if (first) { logs.innerHTML = ''; first = false; }
                    const item = document.createElement('div');
                    item.className = 'card';
                    item.innerHTML = \`
                        <strong>\${data.attendee_name}</strong> (\${data.ticket_code}) — Event #\${data.event_id}
                        <div class="time">Check-in pukul \${data.checked_in_at}</div>
                    \`;
                    logs.prepend(item);
                });
            </script>
        </body>
        </html>
    `);
});

const server = http.createServer(app);

// Izinkan browser dari server Laravel (http://127.0.0.1:8000) terhubung ke Socket.io
const io = new Server(server, {
    cors: {
        origin: '*',
        methods: ['GET', 'POST']
    }
});

// Koneksi ke Redis sebagai Subscriber (pendengar walkie-talkie)
const redisSubscriber = new Redis({
    host: '127.0.0.1',
    port: 6379
});

// Dengarkan channel 'ticket-checked-in' yang dikirim dari Laravel
redisSubscriber.subscribe('ticket-checked-in', (err, count) => {
    if (err) {
        console.error('Gagal subscribe ke Redis:', err);
    } else {
        console.log(`Siap mendengarkan ${count} channel Redis (ticket-checked-in)`);
    }
});

// Saat Laravel mengirim pesan ke Redis, teruskan ke semua browser yang terhubung!
redisSubscriber.on('message', (channel, message) => {
    if (channel === 'ticket-checked-in') {
        const data = JSON.parse(message);
        console.log('Check-in diterima dari Laravel:', data);

        // Broadcast ke browser menggunakan Socket.io
        io.emit('ticket:checked-in', data);
    }
});

io.on('connection', (socket) => {
    console.log('Browser terhubung ke Socket.io:', socket.id);

    socket.on('disconnect', () => {
        console.log('Browser terputus:', socket.id);
    });
});

const PORT = 3000;
server.listen(PORT, () => {
    console.log(`Server Real-Time Node.js berjalan di http://localhost:${PORT}`);
});