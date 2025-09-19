from gtts import gTTS
vocabList = open("vocab_a1.txt","r")
count = 0
language = 'en'
for line in vocabList:
	count += 1
	mytext = format(line.strip())
	print(mytext)
	myobj = gTTS(text=mytext, lang=language, slow=True, tld='co.uk')
	myobj.save("speech_without_spellings/" + mytext + ".mp3")
vocabList.close()
