const path = require('path');
const TerserPlugin = require('terser-webpack-plugin');

module.exports = {
	mode: 'production',
	entry: {
		'theme.min': './assets/src/theme.js' // Input file: theme.js
	},
	output: {
		path: path.resolve(__dirname, 'assets/js'), // Output directory: assets/js
		filename: '[name].js' // Output file name will be theme.min.js
	},
	module: {
		rules: [
			{
				test: /\.js$/,
				exclude: /node_modules/,
				use: {
					loader: 'babel-loader',
					options: {
						presets: ['@babel/preset-env']
					}
				}
			}
		]
	},
	optimization: {
		minimize: true,
		minimizer: [new TerserPlugin()], // Minify JavaScript using Terser
	},
	watch: true, // Watch for changes in theme.js
	watchOptions: {
		aggregateTimeout: 300,
		poll: 1000
	},
	devtool: 'source-map'
};