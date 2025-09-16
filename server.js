const { default: makeWASocket, useMultiFileAuthState, fetchLatestBaileysVersion } = require("@whiskeysockets/baileys")
const { default: P } = require("pino")

async function startSock() {
    // simpan auth di folder auth_info
    const { state, saveCreds } = await useMultiFileAuthState("auth_info")

    const { version } = await fetchLatestBaileysVersion()

    const sock = makeWASocket({
        version,
        logger: P({ level: "silent" }),
        printQRInTerminal: true,
        auth: state
    })

    // event koneksi
    sock.ev.on("connection.update", (update) => {
        const { connection, lastDisconnect } = update
        if (connection === "close") {
            console.log("⚠️ Koneksi terputus, mencoba ulang...")
            startSock()
        } else if (connection === "open") {
            console.log("✅ Koneksi berhasil")
        }
    })

    // event simpan creds
    sock.ev.on("creds.update", saveCreds)

    // contoh kirim pesan (bisa dipanggil dari route express atau manual)
    async function sendMessageTest() {
        await sock.sendMessage("6287789066519@s.whatsapp.net", { text: "Hello from Baileys 👋" })
        console.log("Pesan terkirim ✅")
    }

    // test kirim pesan setelah koneksi open
    setTimeout(sendMessageTest, 5000)
}

startSock()
