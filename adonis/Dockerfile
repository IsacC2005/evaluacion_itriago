FROM node:24-slim

WORKDIR /app

# Dependencias del sistema para pdfkit (fuentes) y compilación
RUN apt-get update && apt-get install -y --no-install-recommends \
    python3 build-essential \
    && rm -rf /var/lib/apt/lists/*

COPY package.json package-lock.json ./
RUN npm ci

COPY . .
RUN chmod +x entrypoint.sh

EXPOSE 3333
CMD ["./entrypoint.sh"]
