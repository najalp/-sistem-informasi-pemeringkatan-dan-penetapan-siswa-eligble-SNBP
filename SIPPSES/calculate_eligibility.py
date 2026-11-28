#!/usr/bin/env python3
import sys
import json

def hitung_skor(nilai_ujian, nilai_raport, bobot_ujian, bobot_raport):
    total = (nilai_ujian * bobot_ujian) + (nilai_raport * bobot_raport)
    eligible = total >= 70  # Ambang batas kelayakan
    return round(total, 2), eligible

def main():
    if len(sys.argv) < 2:
        print(json.dumps({"error": "No input data provided"}))
        sys.exit(1)
    
    try:
        input_data = json.loads(sys.argv[1])
    except json.JSONDecodeError:
        print(json.dumps({"error": "Invalid JSON input"}))
        sys.exit(1)
    
    nilai_ujian = float(input_data.get("nilai_ujian", 0))
    nilai_raport = float(input_data.get("nilai_raport", 0))
    bobot_ujian = float(input_data.get("bobot_ujian", 0.6))
    bobot_raport = float(input_data.get("bobot_raport", 0.4))
    
    total, eligible = hitung_skor(nilai_ujian, nilai_raport, bobot_ujian, bobot_raport)
    result = {"total_skor": total, "status_eligible": eligible}
    print(json.dumps(result))

if __name__ == "__main__":
    main()