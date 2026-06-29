module.exports = {
  apps: [
    {
      name: 'ai-image-studio',
      script: 'php',
      args: 'artisan serve --host=127.0.0.1 --port=8000',
      cwd: '/Users/asus/Documents/ai-image',
      interpreter: 'none',
      env: {
        APP_ENV: 'local',
      },
    },
  ],
};
