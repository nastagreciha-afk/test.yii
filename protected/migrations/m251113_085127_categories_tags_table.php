<?php

class m251113_085127_categories_tags_table extends CDbMigration
{
	public function up()
	{
        $this->createTable('category_tag', array(
            'category_id' => 'integer NOT NULL',
            'tag_id' => 'integer NOT NULL',
            'PRIMARY KEY (category_id, tag_id)',
        ));

        $this->addForeignKey(
            'fk_category_tag_category',
            'category_tag', 'category_id',
            'category', 'id',
            'CASCADE', 'CASCADE'
        );

        $this->addForeignKey(
            'fk_category_tag_tag',
            'category_tag', 'tag_id',
            'tag', 'id',
            'CASCADE', 'CASCADE'
        );

	}

	public function down()
	{
        $this->dropForeignKey('fk_category_tag_category', 'category_tag');
        $this->dropForeignKey('fk_category_tag_tag', 'category_tag');
        $this->dropTable('category_tag');
	}

	/*
	// Use safeUp/safeDown to do migration with transaction
	public function safeUp()
	{
	}

	public function safeDown()
	{
	}
	*/
}