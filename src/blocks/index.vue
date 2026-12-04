<template>
	<!-- the block in the panel: its info bar (with the label) and the first
	     lines of the code as text – never run here; a double click opens the
	     block -->
	<div class="pwPreview" data-kirbyblock="html" @dblclick="open">

		<pwBlockinfo
			:value="$t('kirbyblock-html.name')"
			:layout="label"
			:design="'pwhtml'"
			icon="code"
		/>

		<div class="pw-html-preview">
			<pre v-if="lines">{{ lines }}</pre>
			<p v-else>{{ $t('kirbyblock-html.empty') }}</p>
		</div>

	</div>
</template>

<script>
import pwBlockinfo from '@/../../kirby-pagewizard/src/components/blockinfo.vue'

export default {
	components: {
		pwBlockinfo
	},
	computed: {
		label() {
			return (this.content.htmllabel || '').trim() || null;
		},
		// (six lines at most; longer code fades out)
		lines() {
			const code = (this.content.htmlcode || '').trim();
			return code ? code.split('\n').slice(0, 6).join('\n') : '';
		}
	}
}
</script>

<style>
.pwPreview[data-kirbyblock="html"] .pw-html-preview { padding: 1rem; color: var(--color-text-dimmed); }
.pwPreview[data-kirbyblock="html"] .pw-html-preview pre {
	margin: 0; max-height: 7.5rem; overflow: hidden; white-space: pre-wrap; word-break: break-all;
	font-family: var(--font-mono); font-size: var(--text-xs); line-height: 1.25rem;
	-webkit-mask-image: linear-gradient(to bottom, #000 70%, transparent);
	mask-image: linear-gradient(to bottom, #000 70%, transparent);
}
.pwPreview[data-kirbyblock="html"] .pw-html-preview p { font-size: var(--text-sm); }
</style>
