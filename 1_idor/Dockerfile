FROM node:18-alpine

WORKDIR /usr/src/app

# Install dependencies
COPY package*.json ./
RUN npm install

# Copy the rest of the challenge files (including the Ultra Pro Max UI)
COPY . .

# Expose the port and boot the server.js file
EXPOSE 3000
CMD ["node", "server.js"]