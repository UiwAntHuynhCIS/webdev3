-- Associate the imported Field Guide articles with Joomla's default workflow.
INSERT INTO tft_workflow_associations (item_id, stage_id, extension)
SELECT article.id, stage.id, workflow.extension
FROM tft_content AS article
JOIN tft_workflows AS workflow
    ON workflow.extension = 'com_content.article' AND workflow.`default` = 1
JOIN tft_workflow_stages AS stage
    ON stage.workflow_id = workflow.id AND stage.`default` = 1
LEFT JOIN tft_workflow_associations AS existing
    ON existing.item_id = article.id AND existing.extension = workflow.extension
WHERE article.id BETWEEN 101 AND 105 AND existing.item_id IS NULL;
