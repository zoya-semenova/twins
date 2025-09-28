module.exports = {
  modulePathIgnorePatterns: ["./front_sources/"],
  reporters: [
    'default',
    [
      'jest-html-reporters',
      {
        publicPath: './autotests/html-report',
        filename: 'index.html',
        openReport: false
      },
    ],
  ],
};