import puppeteer from 'puppeteer';

class PuppeteerService {
  constructor() {
    this.browser = null;
    this.page = null;
  }

  async initialize() {
    this.browser = await puppeteer.launch({ headless: true });
    this.page = await this.browser.newPage();
  }

  async close() {
    if (this.browser) {
      await this.browser.close();
    }
  }

  async navigateTo(url) {
    if (!this.page) throw new Error('Puppeteer not initialized');
    await this.page.goto(url, { waitUntil: 'networkidle2' });
    await this.page.waitForSelector('body', { timeout: 1200000 });
  }

  async getContent(format) {
    if (!this.page) throw new Error('Puppeteer not initialized');
    if (format === 'html') {
      return await this.page.evaluate(() => document.documentElement.outerHTML);
    } else {
      return await this.page.evaluate(() => document.body.innerText);
    }
  }
}

export default PuppeteerService;
