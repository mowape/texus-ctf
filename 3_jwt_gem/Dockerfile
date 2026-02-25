FROM node:18-alpine

WORKDIR /usr/src/app

# Install dependencies first (caches this layer for speed)
COPY package*.json ./
RUN npm install

# Copy the rest of the challenge files
COPY . .

# Run as root inside the container so app.db in Ch 2 has write access
EXPOSE 3000
CMD ["node", "app.js"]