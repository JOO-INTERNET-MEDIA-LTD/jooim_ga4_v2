<div class="jooim-joobox-attribution joobox-module-attribution" data-jooim-attribution="jooim_ga4_v2" style="font-size:12px;line-height:1.4;text-align:center;margin:10px 0;"><span>{$joobox_ga4_footer|escape:'html':'UTF-8'}</span> <a href="https://joobox.eu/" target="_blank" rel="noopener noreferrer">joobox.eu</a></div>
{if $joobox_ga4_config}
<script type="application/json" id="joobox-ga4-config">{$joobox_ga4_config nofilter}</script>
<script src="{$joobox_ga4_js|escape:'html':'UTF-8'}" defer></script>
{/if}
{include file='module:jooim_ga4_v2/views/templates/hook/joobox-attribution-script.tpl'}
