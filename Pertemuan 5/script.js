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
  console.log(`Mode diganti ${hitungan} kali`);
});

// Baca preferensi saat halaman dimuat
if (localStorage.getItem("darkMode") === "true") {
  body.classList.add("dark");
  btnToggle.textContent = "☀️ Light Mode";
}

