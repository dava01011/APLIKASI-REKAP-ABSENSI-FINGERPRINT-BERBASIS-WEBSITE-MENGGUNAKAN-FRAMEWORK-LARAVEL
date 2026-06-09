#include <Wire.h>
#include <Adafruit_GFX.h>
#include <Adafruit_SSD1306.h>
#include <Adafruit_Fingerprint.h>
#include <WiFi.h>
#include <HTTPClient.h>
#include <ArduinoJson.h>

// ==================== CONFIG ====================
#define SCREEN_WIDTH 128
#define SCREEN_HEIGHT 64
#define OLED_RESET -1
#define OLED_ADDRESS 0x3C
#define LED_GREEN 25
#define LED_RED 26
#define BUZZER 4

Adafruit_SSD1306 display(SCREEN_WIDTH, SCREEN_HEIGHT, &Wire, OLED_RESET); 
HardwareSerial mySerial(2);
Adafruit_Fingerprint finger = Adafruit_Fingerprint(&mySerial);

// ==================== WIFI & SERVER ====================
const char* ssid = "SA";
const char* password = "shakadutt";
const char* serverName = "http://192.168.12.85:8000/api";

// ==================== GLOBAL ====================
unsigned long lastIdleTime = 0;
unsigned long lastScanTime = 0;
unsigned long lastAnimFrame = 0;
const unsigned long SCAN_COOLDOWN = 3000;
const unsigned long ANIM_FRAME_DELAY = 150;
bool isEnrolling = false;
int currentFrame = 0;
int waveOffset = 0;
int dotCount = 0;
int scanBarY = 0;
int pulseSize = 0;
bool pulseGrow = true;

// ==================== MODERN TEXT ANIMATIONS ====================
void showAnimatedFingerprint() {
  display.clearDisplay();
  
  // ===== ANIMASI 1: SCAN dengan Dots Loading =====
  if (currentFrame < 25) {
    // Judul besar
    display.setTextSize(2);
    display.setCursor(20, 15);
    display.print("SCAN");
    
    // Dots animasi (1-3 dots)
    display.setCursor(75, 15);
    for (int i = 0; i < dotCount; i++) {
      display.print(".");
    }
    
    // Update dots
    if (currentFrame % 5 == 0) {
      dotCount = (dotCount % 3) + 1;
    }
    
    // Teks instruksi
    display.setTextSize(1);
    display.setCursor(10, 45);
    display.print("Letakkan jari Anda");
    
    // Garis dekoratif
    display.drawFastHLine(10, 40, 108, SSD1306_WHITE);
  }
  
  // ===== ANIMASI 2: WAVE BARS =====
  else if (currentFrame < 50) {
    // Teks utama
    display.setTextSize(2);
    display.setCursor(8, 10);
    display.print("READY");
    
    // Wave bars di bawah
    for (int i = 0; i < 10; i++) {
      int barHeight = 3 + abs(sin((waveOffset + i * 20) * 0.0174533) * 12);
      int x = 8 + i * 11;
      display.fillRect(x, 48 - barHeight, 8, barHeight, SSD1306_WHITE);
    }
    
    waveOffset = (waveOffset + 5) % 360;
    
    // Status text
    display.setTextSize(1);
    display.setCursor(20, 55);
    display.print("Sistem Aktif");
  }
  
  // ===== ANIMASI 3: SCANNING BARS =====
  else if (currentFrame < 75) {
    // Kotak scan area
    display.drawRoundRect(10, 5, 108, 45, 4, SSD1306_WHITE);
    
    // Teks SCANNING
    display.setTextSize(2);
    display.setCursor(15, 18);
    display.print("SCANNING");
    
    // Scan bar bergerak
    display.fillRect(12, scanBarY + 7, 104, 3, SSD1306_WHITE);
    display.fillRect(14, scanBarY + 8, 100, 2, SSD1306_WHITE);
    
    scanBarY += 2;
    if (scanBarY > 35) scanBarY = 0;
    
    // Progress text
    display.setTextSize(1);
    display.setCursor(32, 54);
    display.print("Mohon tunggu");
  }
  
  // ===== ANIMASI 4: PULSE TEXT =====
  else {
    // Pulse effect untuk ukuran teks
    if (pulseGrow) {
      pulseSize++;
      if (pulseSize >= 6) pulseGrow = false;
    } else {
      pulseSize--;
      if (pulseSize <= 0) pulseGrow = true;
    }
    
    // Frame luar
    display.drawRoundRect(5, 3, 118, 58, 8, SSD1306_WHITE);
    display.drawRoundRect(7, 5, 114, 54, 6, SSD1306_WHITE);
    
    // Teks PLACE dengan pulse
    int textSize = 2;
    int yOffset = 15 - (pulseSize / 2);
    
    display.setTextSize(textSize);
    display.setCursor(20, yOffset);
    display.print("PLACE");
    
    display.setCursor(15, yOffset + 20);
    display.print("FINGER");
    
    // Garis pulse di bawah
    int lineWidth = 60 + pulseSize * 4;
    int lineX = 34 - pulseSize * 2;
    display.fillRect(lineX, 48, lineWidth, 2, SSD1306_WHITE);
    
    // Status kecil
    display.setTextSize(1);
    display.setCursor(35, 54);
    display.print("ABFi v1.0");
  }
  
  display.display();
  
  // Loop animasi
  currentFrame++;
  if (currentFrame >= 100) {
    currentFrame = 0;
    scanBarY = 0;
    dotCount = 1;
  }
}

// ==================== BUZZER FUNCTIONS ====================
void beep(int duration, int repeat) {
  for (int i = 0; i < repeat; i++) {
    digitalWrite(BUZZER, HIGH);
    delay(duration);
    digitalWrite(BUZZER, LOW);
    if (i < repeat - 1) delay(duration);
  }
}

inline void beepSuccess() { beep(100, 2); }
inline void beepFail() { beep(500, 1); }
inline void beepError() { beep(100, 3); }

void showMessage(const char* line1, const char* line2 = "", int y = 15) {
  display.clearDisplay();
  display.setTextSize(1);
  display.setTextColor(SSD1306_WHITE);
  display.setCursor(0, y);
  display.println(line1);
  if (line2[0] != '\0') {
    display.setCursor(0, y + 15);
    display.println(line2);
  }
  display.display();
}

void showError(const char* msg) {
  Serial.println("✗ ERROR: " + String(msg));
  
  display.clearDisplay();
  
  // X besar
  display.setTextSize(4);
  display.setCursor(45, 8);
  display.print("X");
  
  // Error text
  display.setTextSize(1);
  display.setCursor(0, 48);
  display.println(msg);
  
  display.display();
  
  digitalWrite(LED_RED, HIGH);
  beepFail();
  delay(1500);
  digitalWrite(LED_RED, LOW);
}

void showSuccessAnimation(String name, String info, String status) {
  // Animasi checkmark besar
  display.clearDisplay();
  display.fillCircle(64, 25, 20, SSD1306_WHITE);
  display.setTextColor(SSD1306_BLACK);
  display.setTextSize(3);
  display.setCursor(50, 12);
  display.println("OK");
  
  display.setTextColor(SSD1306_WHITE);
  display.setTextSize(1);
  display.setCursor(15, 50);
  display.println("Selamat Datang!");
  display.display();
  delay(1500);
  
  // Detail info
  display.clearDisplay();
  display.setTextSize(1);
  
  // Header
  display.fillRect(0, 0, 128, 12, SSD1306_WHITE);
  display.setTextColor(SSD1306_BLACK);
  display.setCursor(25, 2);
  display.print("DATA SISWA");
  
  // Content
  display.setTextColor(SSD1306_WHITE);
  display.setCursor(0, 18);
  display.print("Nama:");
  display.setCursor(0, 28);
  display.println(name.substring(0, 18));
  
  display.setCursor(0, 40);
  display.print("Kelas:");
  display.setCursor(0, 50);
  display.println(info.substring(0, 18));
  
  display.display();
  delay(3000);
}

void showEnrollSuccess(String name, int fpId) {
  // Flash putih
  display.clearDisplay();
  display.fillRect(0, 0, 128, 64, SSD1306_WHITE);
  display.display();
  
  for (int i = 0; i < 3; i++) {
    digitalWrite(LED_GREEN, HIGH);
    delay(200);
    digitalWrite(LED_GREEN, LOW);
    delay(200);
  }
  
  // Success message
  display.clearDisplay();
  display.setTextSize(2);
  display.setCursor(10, 8);
  display.print("SUKSES!");
  
  display.setTextSize(1);
  display.setCursor(0, 30);
  display.print("Nama: ");
  display.println(name.substring(0, 14));
  
  display.setCursor(0, 42);
  display.print("ID Sidik Jari: ");
  display.setTextSize(2);
  display.setCursor(50, 52);
  display.print(fpId);
  
  display.display();
  delay(2500);
}

void showEnrollError(String title, String msg) {
  display.clearDisplay();
  
  display.setTextSize(3);
  display.setCursor(25, 8);
  display.println("ERROR");
  
  display.setTextSize(1);
  display.setCursor(0, 35);
  display.println(title);
  display.setCursor(0, 48);
  display.println(msg);
  
  display.display();
  beepError();
  delay(2000);
}

// ==================== HTTP FUNCTIONS ====================
void sendAttendance(int fpId) {
  if (WiFi.status() != WL_CONNECTED) {
    showError("WiFi Terputus");
    return;
  }
  
  HTTPClient http;
  http.setTimeout(8000);
  http.begin(String(serverName) + "/attendance");
  http.addHeader("Content-Type", "application/json");
  
  StaticJsonDocument<128> doc;
  doc["fingerprint_id"] = fpId;
  doc["status"] = "hadir";
  
  String body;
  serializeJson(doc, body);
  
  int code = http.POST(body);
  
  if (code == 200 || code == 201) {
    String res = http.getString();
    DynamicJsonDocument resDoc(512);
    
    if (!deserializeJson(resDoc, res) && resDoc["status"] == "success") {
      String name = resDoc["data"]["user"]["name"].as<String>();
      String kelas = resDoc["data"]["user"]["kelas"].as<String>();
      String status = resDoc["data"]["presensi"]["status"].as<String>();
      
      Serial.println("✓ Absensi: " + name);
      showSuccessAnimation(name, kelas, status);
    } else {
      showSuccessAnimation("FP:" + String(fpId), "-", "Hadir");
    }
  } else if (code == 404) {
    showError("Belum Terdaftar");
  } else {
    showError("Koneksi Gagal");
  }
  
  http.end();
}

void checkEnrollCommand() {
  static unsigned long lastCheck = 0;
  if (millis() - lastCheck < 2000 || WiFi.status() != WL_CONNECTED) return;
  lastCheck = millis();
  
  HTTPClient http;
  http.setTimeout(5000);
  http.begin(String(serverName) + "/check-enroll");
  
  if (http.GET() == 200) {
    DynamicJsonDocument doc(512);
    if (!deserializeJson(doc, http.getString()) && doc["enroll"] == true) {
      int fpId = doc["fingerprint_id"];
      int userId = doc["user_id"];
      String name = doc["name"].as<String>();
      
      Serial.println("→ Enroll: " + name);
      
      // Countdown
      for (int i = 5; i > 0; i--) {
        display.clearDisplay();
        
        display.setTextSize(1);
        display.setCursor(10, 10);
        display.println("SIAP MENDAFTAR");
        
        display.setTextSize(1);
        display.setCursor(10, 25);
        display.println(name.substring(0, 18));
        
        display.setTextSize(1);
        display.setCursor(10, 40);
        display.print("Mulai dalam:");
        
        display.setTextSize(3);
        display.setCursor(55, 48);
        display.println(i);
        
        display.display();
        delay(1000);
      }
      
      isEnrolling = true;
      enrollFingerprint(fpId, userId, name);
      isEnrolling = false;
    }
  }
  http.end();
}

void checkResetCommand() {
  static unsigned long lastCheck = 0;
  if (millis() - lastCheck < 5000 || WiFi.status() != WL_CONNECTED) return;
  lastCheck = millis();
  
  HTTPClient http;
  http.setTimeout(5000);
  http.begin(String(serverName) + "/reset-database");
  
  if (http.GET() == 200) {
    DynamicJsonDocument doc(256);
    if (!deserializeJson(doc, http.getString()) && doc["reset"] == true) {
      Serial.println("→ Reset Database");
      
      display.clearDisplay();
      display.fillRect(0, 0, 128, 64, SSD1306_WHITE);
      display.setTextColor(SSD1306_BLACK);
      display.setTextSize(2);
      display.setCursor(15, 20);
      display.println("RESET");
      display.display();
      beepError();
      delay(1000);
      
      emptyDatabase();
      delay(2000);
      showMessage("SIAP", "Letakkan jari");
    }
  }
  http.end();
}

void completeEnroll(int userId, int fpId, bool success) {
  if (WiFi.status() != WL_CONNECTED) return;
  
  HTTPClient http;
  http.setTimeout(8000);
  http.begin(String(serverName) + "/complete-enroll");
  http.addHeader("Content-Type", "application/json");
  
  StaticJsonDocument<128> doc;
  doc["user_id"] = userId;
  doc["fingerprint_id"] = fpId;
  doc["success"] = success;
  
  String body;
  serializeJson(doc, body);
  http.POST(body);
  http.end();
}

// ==================== ENROLL FUNCTION ====================
void enrollFingerprint(int fpId, int userId, String name) {
  Serial.println("→ Enroll ID:" + String(fpId) + " - " + name);
  
  // SCAN 1
  display.clearDisplay();
  display.setTextSize(2);
  display.setCursor(20, 12);
  display.print("SCAN 1");
  display.setTextSize(1);
  display.setCursor(15, 35);
  display.print("Letakkan jari");
  display.display();
  
  int p = -1, timeout = 0;
  while (p != FINGERPRINT_OK && timeout++ < 100) {
    p = finger.getImage();
    delay(100);
  }
  
  if (p != FINGERPRINT_OK) {
    showEnrollError("Timeout", "Tidak ada jari");
    completeEnroll(userId, fpId, false);
    return;
  }
  
  if (finger.image2Tz(1) != FINGERPRINT_OK) {
    showEnrollError("Gagal", "Konversi scan 1");
    completeEnroll(userId, fpId, false);
    return;
  }
  
  Serial.println("✓ Scan 1 OK");
  
  // ANGKAT JARI
  display.clearDisplay();
  display.setTextSize(2);
  display.setCursor(20, 12);
  display.print("TAHAN");
  display.setTextSize(1);
  display.setCursor(25, 35);
  display.print("jari Anda");
  display.display();
  
  digitalWrite(LED_GREEN, HIGH);
  
  for (int i = 0; i < 10; i++) {
    finger.getImage();
    delay(50);
  }
  delay(2000);
  digitalWrite(LED_GREEN, LOW);
  
  for (int i = 0; i < 10; i++) {
    finger.getImage();
    delay(50);
  }
  delay(500);
  
  // SCAN 2
  display.clearDisplay();
  display.setTextSize(2);
  display.setCursor(20, 12);
  display.print("SCAN 2");
  display.setTextSize(1);
  display.setCursor(8, 35);
  display.print("Letakkan jari");
  display.display();
  
  p = -1; timeout = 0;
  while (p != FINGERPRINT_OK && timeout++ < 100) {
    p = finger.getImage();
    delay(100);
  }
  
  if (p != FINGERPRINT_OK) {
    showEnrollError("Timeout", "Tidak ada jari");
    completeEnroll(userId, fpId, false);
    return;
  }
  
  if (finger.image2Tz(2) != FINGERPRINT_OK) {
    showEnrollError("Gagal", "Konversi scan 2");
    completeEnroll(userId, fpId, false);
    return;
  }
  
  Serial.println("✓ Scan 2 OK");
  
  // CREATE MODEL
  display.clearDisplay();
  display.setTextSize(1);
  display.setCursor(20, 20);
  display.print("Memproses");
  display.setTextSize(2);
  display.setCursor(35, 35);
  display.print("...");
  display.display();
  
  p = finger.createModel();
  if (p == FINGERPRINT_ENROLLMISMATCH) {
    showEnrollError("Tidak Cocok", "Ulangi enroll");
    completeEnroll(userId, fpId, false);
    return;
  } else if (p != FINGERPRINT_OK) {
    showEnrollError("Gagal Model", "Error:" + String(p));
    completeEnroll(userId, fpId, false);
    return;
  }
  
  // SAVE MODEL
  if (finger.storeModel(fpId) != FINGERPRINT_OK) {
    showEnrollError("Gagal Simpan", "Coba lagi");
    completeEnroll(userId, fpId, false);
    return;
  }
  
  Serial.println("✓ Enroll berhasil!");
  showEnrollSuccess(name, fpId);
  completeEnroll(userId, fpId, true);
  beepSuccess();
  
  delay(2000);
  showMessage("SIAP", "Letakkan jari");
}

// ==================== DATABASE ====================
void emptyDatabase() {
  finger.getTemplateCount();
  int before = finger.templateCount;
  
  display.clearDisplay();
  display.setTextSize(1);
  display.setCursor(20, 20);
  display.print("Menghapus...");
  display.display();
  
  if (finger.emptyDatabase() == FINGERPRINT_OK) {
    finger.getTemplateCount();
    Serial.println("✓ Dihapus: " + String(before) + " FP");
    
    display.clearDisplay();
    display.setTextSize(2);
    display.setCursor(15, 12);
    display.println("SUKSES");
    display.setTextSize(1);
    display.setCursor(15, 35);
    display.print("Dihapus: ");
    display.print(before);
    display.println(" FP");
    display.display();
    beepSuccess();
  } else {
    showError("Gagal Reset");
  }
  delay(2000);
}

void listAllFingerprints() {
  finger.getTemplateCount();
  Serial.println("Total FP: " + String(finger.templateCount));
  
  if (finger.templateCount == 0) {
    Serial.println("Database kosong");
    return;
  }
  
  int found = 0;
  String ids = "";
  
  for (int id = 1; id <= 200; id++) {
    if (finger.loadModel(id) == FINGERPRINT_OK) {
      if (ids.length() > 0) ids += ",";
      ids += String(id);
      found++;
    }
    delay(5);
  }
  
  Serial.println("IDs: " + ids);
}

// ==================== SETUP ====================
void setup() {
  Serial.begin(115200);
  delay(500);
  
  Serial.println("\n=== ESP32 FINGERPRINT ===");
  
  pinMode(LED_GREEN, OUTPUT);
  pinMode(LED_RED, OUTPUT);
  pinMode(BUZZER, OUTPUT);
  digitalWrite(LED_GREEN, LOW);
  digitalWrite(LED_RED, LOW);
  digitalWrite(BUZZER, LOW);

  Wire.begin(21, 22);
  
  if (!display.begin(SSD1306_SWITCHCAPVCC, OLED_ADDRESS)) {
    if (!display.begin(SSD1306_SWITCHCAPVCC, 0x3D)) {
      Serial.println("✗ OLED tidak ditemukan!");
      while (1) {
        digitalWrite(LED_RED, HIGH);
        beep(200, 1);
        digitalWrite(LED_RED, LOW);
        delay(200);
      }
    }
  }

  // TAMPILAN AWAL - ABFi
  display.clearDisplay();
  display.setTextColor(SSD1306_WHITE);
  
  // Logo text dengan frame
  display.drawRoundRect(15, 8, 98, 35, 6, SSD1306_WHITE);
  display.setTextSize(3);
  display.setCursor(30, 18);
  display.println("ABFi");
  
  display.setTextSize(1);
  display.setCursor(20, 48);
  display.println("Fingerprint v1.0");
  
  display.display();
  beep(100, 1);
  delay(2000);

  // Init sensor
  mySerial.begin(57600, SERIAL_8N1, 16, 17);
  finger.begin(57600);
  
  if (!finger.verifyPassword()) {
    showError("Sensor Error!");
    beepError();
    while (1);
  }
  
  Serial.println("✓ Sensor OK");
  
  display.clearDisplay();
  display.setTextSize(2);
  display.setCursor(15, 20);
  display.print("SENSOR");
  display.setCursor(35, 38);
  display.print("OK");
  display.display();
  beepSuccess();
  delay(1000);
  
  listAllFingerprints();

  // WiFi
  display.clearDisplay();
  display.setTextSize(1);
  display.setCursor(25, 20);
  display.print("Koneksi WiFi");
  display.setCursor(40, 35);
  display.print("...");
  display.display();
  
  WiFi.begin(ssid, password);
  
  int tries = 0;
  while (WiFi.status() != WL_CONNECTED && tries++ < 20) {
    delay(500);
  }

  if (WiFi.status() == WL_CONNECTED) {
    Serial.println("✓ WiFi: " + WiFi.localIP().toString());
    
    display.clearDisplay();
    display.setTextSize(2);
    display.setCursor(10, 12);
    display.print("WiFi OK");
    display.setTextSize(1);
    display.setCursor(0, 35);
    display.println(WiFi.localIP().toString());
    display.display();
    
    beepSuccess();
    delay(2000);
  } else {
    display.clearDisplay();
    display.setTextSize(1);
    display.setCursor(15, 20);
    display.print("WiFi Gagal");
    display.setCursor(15, 35);
    display.print("Mode Offline");
    display.display();
    
    beepError();
    delay(2000);
  }

  Serial.println("=== SISTEM SIAP ===\n");
  showAnimatedFingerprint();
  beep(150, 1);
  lastIdleTime = millis();
  lastAnimFrame = millis();
}

// ==================== LOOP ====================
void loop() {
  if (!isEnrolling) {
    checkEnrollCommand();
    checkResetCommand();
  }

  // Update animasi idle screen
  if (millis() - lastAnimFrame > ANIM_FRAME_DELAY && !isEnrolling) {
    showAnimatedFingerprint();
    lastAnimFrame = millis();
  }

  if (millis() - lastScanTime < SCAN_COOLDOWN) {
    delay(50);
    return;
  }

  if (!isEnrolling) {
    uint8_t p = finger.getImage();
    if (p == FINGERPRINT_OK) {
      if (finger.image2Tz() == FINGERPRINT_OK) {
        p = finger.fingerSearch();
        
        if (p == FINGERPRINT_OK) {
          Serial.println("✓ Match ID:" + String(finger.fingerID));
          digitalWrite(LED_GREEN, HIGH);
          beepSuccess();
          sendAttendance(finger.fingerID);
          digitalWrite(LED_GREEN, LOW);
          lastScanTime = millis();
          
        } else if (p == FINGERPRINT_NOTFOUND) {
          Serial.println("✗ Tidak dikenal");
          showError("Tidak Dikenal");
          beepFail();
          lastScanTime = millis();
        }
      }
    }
  }

  delay(50);
}