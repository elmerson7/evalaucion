.PHONY: up down reset setup web mobile apk

up:
	docker compose up -d --build

down:
	docker compose down

reset:
	docker compose down -v
	docker compose up -d --build

setup:
	cd web && npm install
	cd mobile && npm install

web:
	cd web && npx ng serve --host 0.0.0.0

mobile:
	cd mobile && npx ionic serve

apk:
	cd mobile && npx ionic build
	docker compose run --rm android sh -c "cd /app && npx cap sync android && cd android && ./gradlew assembleDebug"
	@echo "APK en mobile/android/app/build/outputs/apk/debug/app-debug.apk"