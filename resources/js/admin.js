import "trix";
import "trix/dist/trix.css";

// Admin hanya menulis teks, jadi upload file di dalam editor dimatikan
document.addEventListener("trix-file-accept", (e) => e.preventDefault());
