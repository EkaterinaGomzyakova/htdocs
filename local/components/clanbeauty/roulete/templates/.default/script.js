class Roulete {
	chart = {};
	pieSeries = {};
	signedParameters = '';
	agreementCheckbox = document.querySelector('.roulete-form #roulete_agreement');

	constructor(signedParameters) {
		this.signedParameters = signedParameters;
	}

	closeWindow(e) {
		e.preventDefault();
		BX.setCookie("roulete_disabled", "true", { expires: 60, path: '/' });
		$('.roulete-container').hide();
		return false;
	}

	roll() {
		if(!this.agreementCheckbox.checkValidity()) {
			this.agreementCheckbox.reportValidity();
			return false;
		}

		$('#roll-btn').hide();
		$('.roulete-order-count').hide();
		$('.again').hide();
		$('#agreement-form').hide();
		$('#order-id').hide();


		BX.ajax.runComponentAction("clanbeauty:roulete", 'getRouleteResult', {
			mode: 'class',
			signedParameters: this.signedParameters
		}).then((response) => {
			if(response.data.id) {
				this.rotateRoulete(response.data.id);
				window.setTimeout(() => {
					this.showMessage(response.data.status, response.data.message);
					if(parseInt(response.data.ordersLeft) > 0) {
						$('.again').show();
						$('.roulete-order-count').show();
						$('.roulete-order-count').html(response.data.ordersLeftText);
					}
				}, 6000);
			} else {
				this.showMessage(response.data.status, response.data.message)
			}
		});
	}
	rotateRoulete(id) {
		let wonSlice = {};

		this.pieSeries.slices.each(function(slice) { 
			if(slice.dataItem.id == id) {
				wonSlice = slice;
			}
		});

		if(wonSlice) {
			let angle = wonSlice.startAngle + (wonSlice.arc / 2) + 90;
			angle += this.randomIntFromInterval(-20, 20);
			angle += 360 * 10; //360 deg * 10 turns
			$('#roulete-circle').css('transform', 'rotate(' + angle + 'deg)'); 
		}
	}

	showMessage(status, message) {
		$('#roulete-message').show();
		$('#roulete-message').addClass(status).html(message);
	}

	initChart(prizes) {
		am4core.options.classNamePrefix = "clanRoulete-";

		am4core.options.autoSetClassName = true;

		this.chart = am4core.create("roulete-circle", am4charts.PieChart);
		this.chart.radius = am4core.percent(100);
		
		this.chart.logo.disabled = true;
		this.chart.data = prizes;

		this.pieSeries = this.chart.series.push(new am4charts.PieSeries());
		this.pieSeries.dataFields.value = 'size';
		this.pieSeries.dataFields.category = "name";
		this.pieSeries.dataFields.id = "id";

		this.pieSeries.tooltip.disabled = true;
		this.pieSeries.tooltip.opacity = 1;
		this.pieSeries.ticks.template.disabled = true;
		this.pieSeries.alignLabels = false;
		this.pieSeries.labels.template.fontsize = 14;
		this.pieSeries.labels.template.radius = am4core.percent(-90);
		this.pieSeries.labels.template.fill = "text_color";
		this.pieSeries.labels.template.relativeRotation = 90;
		this.pieSeries.labels.template.maxWidth = 150;

		let slice = this.pieSeries.slices.template;
		slice.propertyFields.fill = "color";
		slice.states.getKey("hover").properties.scale = 1;
		slice.states.getKey("active").properties.shiftRadius = 0;

		this.chart.events.on('ready', () => {
			this.pieSeries.labels.each((el) => {
				let image = el.createChild(am4core.Image);
				image.href = el.dataItem.dataContext.image;
				image.height = 64;
				image.width = 64;

				el.html = `<p>${el.dataItem.dataContext.name}</p><img src='${el.dataItem.dataContext.image}'/>`;
			});
			document.querySelector('.roulete-container').style = "display: block";
		});
		
	}

	randomIntFromInterval(min, max) { // min and max included 
		return Math.floor(Math.random() * (max - min + 1) + min)
	}
}