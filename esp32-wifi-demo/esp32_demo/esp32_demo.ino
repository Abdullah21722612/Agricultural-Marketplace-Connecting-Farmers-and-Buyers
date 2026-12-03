#include <WiFi.h>
#include <HTTPClient.h>

// 1. Replace with your WiFi credentials
const char* ssid = "a";
const char* password = "44477777";

// 2. Replace with your computer's local IP address (e.g., http://192.168.1.100:3000/api/data)
const char* serverUrl = "http://192.168.0.100:3000/api/data";

unsigned long lastSendTime = 0;
const unsigned long sendInterval = 3000; // Send data every 3 seconds

void setup() {
  Serial.begin(115200);
  delay(1000);

  Serial.println();
  Serial.print("Connecting to WiFi: ");
  Serial.println(ssid);

  WiFi.begin(ssid, password);
  while (WiFi.status() != WL_CONNECTED) {
    delay(500);
    Serial.print(".");
  }

  Serial.println("\nWiFi connected!");
  Serial.print("ESP32 IP Address: ");
  Serial.println(WiFi.localIP());
}

void loop() {
  if (millis() - lastSendTime >= sendInterval) {
    lastSendTime = millis();

    if (WiFi.status() == WL_CONNECTED) {
      HTTPClient http;
      http.begin(serverUrl);
      http.addHeader("Content-Type", "application/json");

      // Demo sensor values (no external sensor needed)
      float temperature = 24.0 + (random(0, 100) / 10.0); // 24.0 - 33.9 °C
      float humidity = 50.0 + (random(0, 200) / 10.0);    // 50.0 - 69.9 %
      long rssi = WiFi.RSSI();
      unsigned long uptime = millis() / 1000;

      String jsonPayload = "{";
      jsonPayload += "\"device\":\"ESP32-Demo\",";
      jsonPayload += "\"temperature\":" + String(temperature, 1) + ",";
      jsonPayload += "\"humidity\":" + String(humidity, 1) + ",";
      jsonPayload += "\"rssi\":" + String(rssi) + ",";
      jsonPayload += "\"uptime\":" + String(uptime);
      jsonPayload += "}";

      Serial.print("Sending: ");
      Serial.println(jsonPayload);

      int httpResponseCode = http.POST(jsonPayload);
      if (httpResponseCode > 0) {
        Serial.print("Server response code: ");
        Serial.println(httpResponseCode);
      } else {
        Serial.print("Error sending POST: ");
        Serial.println(httpResponseCode);
      }

      http.end();
    } else {
      Serial.println("WiFi disconnected, reconnecting...");
      WiFi.reconnect();
    }
  }
}
