class Roulete {
	chart = {};
	pieSeries = {};
	signedParameters = '';

	constructor(signedParameters) {
		this.signedParameters = signedParameters;
	}

	closeWindow() {
		BX.setCookie("roulete_disabled", "true", { expires: 3600, path: '/' });
		$('.roulete-container').hide();
	}

	roll() {
		$('.btn-roulete').hide();
		$('#roulete-message').show();

		BX.ajax.runComponentAction("clanbeauty:roulete", 'getRouleteResult', {
			mode: 'class',
			signedParameters: this.signedParameters
		}).then((response) => {
			if(response.data.id) {
				this.rotateRoulete(response.data.id);
				window.setTimeout(() => {this.showMessage(response.data.status, response.data.message)}, 6000);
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
			angle += 360 * 10; //360 deg * 10 turns
			$('#roulete-circle').css('transform', 'rotate(-' + angle + 'deg)'); 
		}
	}

	showMessage(status, message) {
		$('#roulete-message').addClass(status).html(message);
	}

	initChart(prizes) {
		this.chart = am4core.create("roulete-circle", am4charts.PieChart);
		this.chart.data = prizes;

		this.pieSeries = this.chart.series.push(new am4charts.PieSeries());
		this.pieSeries.dataFields.value = "probability";
		this.pieSeries.dataFields.category = "name";
		this.pieSeries.dataFields.id = "id";

		this.chart.logo.disabled = true;
		this.pieSeries.tooltip.disabled = true;
		this.pieSeries.tooltip.opacity = 1;
		this.pieSeries.ticks.template.disabled = true;
		this.pieSeries.alignLabels = false;
		this.pieSeries.labels.template.text = "{name}";
		this.pieSeries.labels.template.radius = am4core.percent(-90);
		this.pieSeries.labels.template.fill = am4core.color("white");
		this.pieSeries.labels.template.relativeRotation = 90;
		let slice = this.pieSeries.slices.template;
		slice.propertyFields.fill = "color";
		slice.states.getKey("hover").properties.scale = 1;
		slice.states.getKey("active").properties.shiftRadius = 0;
	}
}