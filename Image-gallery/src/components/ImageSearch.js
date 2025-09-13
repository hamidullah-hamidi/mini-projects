import { useState } from 'react';

function ImageSearch({ searchText }) {
  const [text, setText] = useState('');

  function onSubmit(e) {
    e.preventDefault();
    searchText(text);
  }

  return (
    <div className='mx-w-sm rounded overflow-hidden my-10 mx-auto'>
      <form onSubmit={onSubmit} className='w-full max-w-sm m-auto'>
        <div className='flex items-center border-b-2 border-teal-500'>
          <input
            value={text}
            onChange={(e) => setText(e.target.value)}
            className=' appearance-none bg-transparent border-none w-full text-green-700  mr-3 py-1 px-2 leading-tight focus:outline-none'
            type='text'
            placeholder='Search ImageTerm...'
          />
          <button
            className=' flex-shrink-0 bg-teal-500 hover:bg-teal-700 border-teal-500 hover:border-teal-700 text-sm border-4 text-white py-1 px-2 rounded'
            type='submit'
          >
            Search
          </button>
        </div>
      </form>
    </div>
  );
}

export default ImageSearch;
