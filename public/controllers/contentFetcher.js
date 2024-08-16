class ContentFetcher {
    constructor(puppeteerService, url, outputFormat = 'html') {
      this.puppeteerService = puppeteerService;
      this.url = url;
      this.outputFormat = outputFormat;
    }

    async fetch() {
      await this.puppeteerService.initialize();
      try {
        await this.puppeteerService.navigateTo(this.url);
        const content = await this.puppeteerService.getContent(this.outputFormat);
        console.log(content);
      } catch (error) {
        console.error('Error:', error);
        process.exit(1); // Exit with an error code
      } finally {
        await this.puppeteerService.close();
      }
    }
  }

  export default ContentFetcher;
