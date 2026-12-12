const path = require( 'path' );
const wpConfig = require( '@wordpress/scripts/config/webpack.config' );

const baseConfig = Array.isArray( wpConfig ) ? wpConfig[ 1 ] : wpConfig;

module.exports = {
	...baseConfig,
	entry: {
		index: path.resolve( __dirname, 'src/frontend/index.js' ),
	},
	output: {
		...baseConfig.output,
		path: path.resolve( __dirname, 'build/frontend' ),
		filename: '[name].js',
		module: true,
		library: {
			type: 'module',
		},
	},
	experiments: {
		...( baseConfig.experiments || {} ),
		outputModule: true,
	},
};
