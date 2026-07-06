// Pilih tombol dan body
const btnToggle = document.querySelector("#btnToggle");
const body = document.body;

let hitungan = 0;

// Tambahkan event listener saat tombol diklik
btnToggle.addEventListener("click", () => {
  // Toggle class 'dark' pada <body>
  body.classList.toggle("dark");
  const isDark = body.classList.contains("dark");
  
  // Simpan preferensi ke localStorage
  localStorage.setItem("darkMode", isDark);
  
  // Ganti teks tombol sesuai mode aktif
  btnToggle.textContent = isDark ? "☀️ Light Mode" : "🌙 Dark Mode";
  
  // Hitung berapa kali mode diganti
  hitungan++;
  console.log(`Mode changed ${hitungan} times`);
});

// Baca preferensi saat halaman dimuat
if (localStorage.getItem("darkMode") === "true") {
  body.classList.add("dark");
  btnToggle.textContent = "☀️ Light Mode";
}

// ===== FETCH API: FAKTA KUCING =====

const isiFakta   = document.querySelector("#isi-fakta");
const btnRefresh = document.querySelector("#btnRefresh");
const koleksiFakta = [];

async function ambilFakta() {
  // Tampilkan loading indicator
  isiFakta.textContent = "⏳ Loading fact...";

  try {
    const response = await fetch("https://catfact.ninja/fact");

    // Cek apakah HTTP response OK (status 200-299)
    if (!response.ok) {
      throw new Error("HTTP Error: " + response.status);
    }

    const data = await response.json();

    // Tampilkan fakta ke DOM
    isiFakta.textContent = data.fact;

    // (Bonus) Masukkan fakta yang berhasil di-fetch ke koleksi
    koleksiFakta.push(data.fact);
    updateDaftarFakta();

  } catch (error) {
    // Tampilkan pesan error yang ramah
    isiFakta.textContent = "⚠️ Failed to load fact. Check your internet connection.";
    console.error("Error:", error.message);
  }
}

// Jalankan saat halaman pertama kali dimuat
ambilFakta();

// Jalankan ulang saat tombol diklik
btnRefresh.addEventListener("click", ambilFakta);

// ===== TAHAP 5 (BONUS): RENDER ARRAY KE DOM =====

function updateDaftarFakta() {
  const ul = document.querySelector("#daftar-fakta");
  if (ul) {
    ul.innerHTML = koleksiFakta
      .map(fakta => `<li>${fakta}</li>`)
      .join("");
  }
}

async function ambilDanSimpan() {
  try {
    const response = await fetch("https://catfact.ninja/fact");
    const data = await response.json();
    koleksiFakta.push(data.fact);
    updateDaftarFakta();
  } catch (error) {
    console.error("Error ambilDanSimpan:", error.message);
  }
}
