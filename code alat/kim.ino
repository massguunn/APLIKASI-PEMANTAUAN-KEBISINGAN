#include <ESP8266WiFi.h>
#include <ESP8266HTTPClient.h>

// =============================
// KONFIGURASI WIFI DAN SERVER
// =============================
const char* ssid = "vivo";           // Ganti dengan SSID WiFi kamu
const char* password = "12345678";   // Ganti dengan password WiFi kamu
String serverName = "http://192.168.21.77/noise/update.php"; // Alamat server PHP

// =============================
// PIN DAN KONFIGURASI SENSOR
// =============================
#ifndef D1
  #define D1 5     // Tambahkan definisi D1 agar tidak error pada Generic ESP8266
#endif

const int micPin = A0;    // Pin sensor suara (Analog)
const int ledPin = D1;    // LED indikator (GPIO5)
int threshold = 60;       // ⚙️ Ambang batas kebisingan (lebih sensitif)

// =============================
// SETUP AWAL
// =============================
void setup() {
  Serial.begin(115200);
  pinMode(ledPin, OUTPUT);
  digitalWrite(ledPin, LOW);

  Serial.println("\nMenghubungkan ke WiFi...");
  WiFi.begin(ssid, password);

  int retry = 0;
  while (WiFi.status() != WL_CONNECTED && retry < 20) {
    delay(500);
    Serial.print(".");
    retry++;
  }

  if (WiFi.status() == WL_CONNECTED) {
    Serial.println("\n✅ Terhubung ke WiFi!");
    Serial.print("Alamat IP: ");
    Serial.println(WiFi.localIP());
  } else {
    Serial.println("\n❌ Gagal tersambung ke WiFi. Periksa SSID dan Password.");
  }
}

// =============================
// LOOP UTAMA
// =============================
void loop() {
  int noiseLevel = analogRead(micPin);
  Serial.print("Tingkat Kebisingan: ");
  Serial.println(noiseLevel);

  // LED indikator untuk kebisingan tinggi
  if (noiseLevel > threshold) {
    digitalWrite(ledPin, HIGH);
    Serial.println("⚠️  Kebisingan tinggi terdeteksi!");
  } else {
    digitalWrite(ledPin, LOW);
  }

  // Kirim data ke server
  if (WiFi.status() == WL_CONNECTED) {
    WiFiClient client;
    HTTPClient http;

    http.begin(client, serverName);
    http.addHeader("Content-Type", "application/x-www-form-urlencoded");

    String postData = "noise_level=" + String(noiseLevel);
    int httpCode = http.POST(postData);

    if (httpCode > 0) {
      String response = http.getString();
      Serial.println("Server response: " + response);
    } else {
      Serial.print("❌ Error kirim data. Kode: ");
      Serial.println(httpCode);
    }

    http.end();
  } else {
    Serial.println("⚠️  WiFi terputus, mencoba sambung ulang...");
    WiFi.disconnect();
    WiFi.begin(ssid, password);
  }

  delay(2000); // kirim data setiap 2 detik
}
