// Blocks
import pwhtml from "@/blocks/index.vue";

// Render
panel.plugin("kirbydesk/kirbyblock-html", {
	blocks: {
		pwhtml: pwhtml
	},
	// (types of their own, see src/extensions/fields.php)
	fields: {
		pwhtmlcode: { extends: 'k-textarea-field' },
		pwhtmllabel: { extends: 'k-text-field' }
	}
});
