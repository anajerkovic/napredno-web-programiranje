const { Pool } = require('pg');

module.exports = new Pool({
  host: 'localhost',
  port: 5432,
  user: 'postgres',
  password: '7AyMue6N',
  database: 'web_LV2',
});