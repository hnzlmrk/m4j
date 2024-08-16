import PuppeteerService from './services/puppeteerService.js';
import ContentFetcher from './controllers/contentFetcher.js';
import parseArguments from './utils/argumentParser.js';

const { url, outputFormat } = parseArguments();
const puppeteerService = new PuppeteerService();
const contentFetcher = new ContentFetcher(puppeteerService, url, outputFormat);

contentFetcher.fetch();
