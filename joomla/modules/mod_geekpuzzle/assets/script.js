var geekPuzzleGame = window.geekPuzzleGame || {};

(function($) {
	geekPuzzleGame = function (puzzleId, options) {
		var self = this;
		this.options = $.extend( {}, {
			imgSrc: '',
			tileCount: 4,
			border: true,
			emptyTileColor: '#FFFFFF',
			message: 'You solved it!'
		}, options );

		var puzzle = document.getElementById(puzzleId);
		var context = puzzle.getContext('2d');

		var img = new Image();
		img.src = this.options.imgSrc;
		img.addEventListener('load', function(){ self.drawTiles(); }, false);

		var tileCount = this.options.tileCount,
			boardWidth = puzzle.width,
			boardHeight = puzzle.height;

		var tileWidth = boardWidth / tileCount;
		var tileHeight = boardHeight / tileCount;

		var clickLoc = {
			x: 0,
			y:0
		};
		var emptyLoc = {
			x: 0,
			y:0
		};

		var solved = false;
		var boardParts = null;

		this.setBoard = function() {
			boardParts = new Array(tileCount);
			for (var i = 0; i < tileCount; ++i) {
				boardParts[i] = new Array(tileCount);
				for (var j = 0; j < tileCount; ++j) {
					boardParts[i][j] = new Object;
					boardParts[i][j].x = (tileCount - 1) - i;
					boardParts[i][j].y = (tileCount - 1) - j;
				}
			}
			emptyLoc.x = boardParts[tileCount - 1][tileCount - 1].x;
			emptyLoc.y = boardParts[tileCount - 1][tileCount - 1].y;
			solved = false;
		};

		this.drawTiles = function() {
			context.clearRect ( 0 , 0 , boardWidth , boardHeight );
			for (var i = 0; i < tileCount; ++i) {
				for (var j = 0; j < tileCount; ++j) {
					var x = boardParts[i][j].x;
					var y = boardParts[i][j].y;
					if(i != emptyLoc.x || j != emptyLoc.y || solved == true) {
						context.drawImage(img, x * tileWidth, y * tileHeight, tileWidth, tileHeight,
							i * tileWidth, j * tileHeight, tileWidth, tileHeight);
						if(!solved && self.options.border) {
							context.strokeRect(i * tileWidth, j * tileHeight, tileWidth+1, tileHeight+1);
						}
					} else {
						context.fillStyle = self.options.emptyTileColor;
						context.fillRect(i * tileWidth, j * tileHeight, tileWidth, tileHeight);
					}
				}
			}
		};

		this.distance  = function (x1, y1, x2, y2) {
			return Math.abs(x1 - x2) + Math.abs(y1 - y2);
		};

		this.slideTile  = function (toLoc, fromLoc) {
			if (!solved) {
				boardParts[toLoc.x][toLoc.y].x = boardParts[fromLoc.x][fromLoc.y].x;
				boardParts[toLoc.x][toLoc.y].y = boardParts[fromLoc.x][fromLoc.y].y;
				boardParts[fromLoc.x][fromLoc.y].x = tileCount - 1;
				boardParts[fromLoc.x][fromLoc.y].y = tileCount - 1;
				toLoc.x = fromLoc.x;
				toLoc.y = fromLoc.y;
				self.checkSolved();
			}
		};

		this.checkSolved = function () {
			var flag = true;
			for (var i = 0; i < tileCount; ++i) {
				for (var j = 0; j < tileCount; ++j) {
					if (boardParts[i][j].x != i || boardParts[i][j].y != j) {
						flag = false;
					}
				}
			}
			solved = flag;
		}

		self.setBoard();
		//self.drawTiles();
		puzzle.onclick = function(e) {
			var bounds = this.getBoundingClientRect();
			clickLoc.x = Math.floor((e.clientX - bounds.left - this.clientLeft) / this.clientWidth * tileCount);
			clickLoc.y = Math.floor((e.clientY - bounds.top - this.clientTop) / this.clientHeight * tileCount);
			if (clickLoc.x < 0 || clickLoc.x >= tileCount || clickLoc.y < 0 || clickLoc.y >= tileCount) {
				return;
			}
			if (self.distance(clickLoc.x, clickLoc.y, emptyLoc.x, emptyLoc.y) == 1) {
				self.slideTile(emptyLoc, clickLoc);
				self.drawTiles();
			}
			if (solved) {
				setTimeout(function() {alert(self.options.message);}, 500);
			}
		};

	}
})(jQuery);