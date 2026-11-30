FROM mcr.microsoft.com/devcontainers/php:8.3

# Node.js for the TypeScript library (vitest, tsc)
RUN apt-get update -qq && \
    apt-get install -y -qq --no-install-recommends curl ca-certificates && \
    curl -fsSL https://deb.nodesource.com/setup_20.x | bash - && \
    apt-get install -y -qq --no-install-recommends nodejs && \
    rm -rf /var/lib/apt/lists/*

# Composer is included in the base image; nothing else needed.
