function parseArguments() {
  const url = process.argv[2];
  const outputFormat = process.argv[3] || 'html';

  if (!url) {
    console.error('URL is required');
    process.exit(1); // Exit with an error code
  }

  return { url, outputFormat };
}

export default parseArguments;
